<?php

namespace App\Http\Controllers;

use App\Models\PerjanjianDocument;
use App\Models\Permohonan;
use App\Models\StatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PerjanjianController extends Controller
{
    public function index(Permohonan $permohonan): View
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);

        $this->ensureDocumentsInitialized($permohonan);

        $documents = $permohonan->perjanjianDocuments()
            ->whereIn('document_key', $this->definitionKeys())
            ->with(['uploader', 'verifier'])
            ->get()
            ->sortBy(fn (PerjanjianDocument $doc) => $this->documentSortIndex($doc->document_key))
            ->values();

        return view('perjanjian.index', [
            'permohonan' => $permohonan,
            'documents' => $documents,
            'isStaff' => Auth::user()?->role !== 'participant',
        ]);
    }

    public function downloadTemplate(Permohonan $permohonan, PerjanjianDocument $document)
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);
        $this->ensureDocumentOwnership($permohonan, $document);

        if (empty($document->template_filename)) {
            abort(404, 'Template dokumen tidak ditemui.');
        }

        $templatePath = base_path('modulPerjanjianTemplates'.DIRECTORY_SEPARATOR.$document->template_filename);
        if (!file_exists($templatePath)) {
            abort(404, 'Fail template tidak wujud dalam folder template.');
        }

        $downloadName = sprintf(
            'Template_%s_%s.%s',
            $this->slugify($document->document_name),
            $permohonan->id,
            pathinfo($document->template_filename, PATHINFO_EXTENSION)
        );

        return response()->download($templatePath, $downloadName);
    }

    public function uploadDocument(Request $request, Permohonan $permohonan, PerjanjianDocument $document): RedirectResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);
        $this->ensureDocumentOwnership($permohonan, $document);

        if ($document->required_uploader !== 'participant') {
            return back()->with('error', 'Dokumen ini bukan untuk muat naik peserta.');
        }

        if (Auth::user()?->role !== 'participant') {
            return back()->with('error', 'Hanya peserta boleh memuat naik dokumen ini.');
        }

        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $storedPath = $validated['file']->store('perjanjian/'.$permohonan->id, 'local');

        $document->update([
            'uploaded_file_path' => $storedPath,
            'uploaded_original_name' => $validated['file']->getClientOriginalName(),
            'uploaded_mime' => $validated['file']->getMimeType(),
            'uploaded_size' => $validated['file']->getSize(),
            'uploaded_at' => now(),
            'uploaded_by' => Auth::id(),
            'verification_status' => 'menunggu',
            'verification_note' => null,
            'verified_at' => null,
            'verified_by' => null,
        ]);

        // Participant must explicitly submit after all files are uploaded.
        if (!is_null($permohonan->perjanjian_submitted_at)) {
            $permohonan->update(['perjanjian_submitted_at' => null]);
        }

        $this->syncPermohonanStatus($permohonan->fresh('perjanjianDocuments'));

        return back()->with('success', 'Dokumen berjaya dimuat naik.');
    }

    public function verifyDocument(Request $request, Permohonan $permohonan, PerjanjianDocument $document): RedirectResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);
        $this->ensureDocumentOwnership($permohonan, $document);

        if (Auth::user()?->role === 'participant') {
            return back()->with('error', 'Hanya sekretariat boleh mengesahkan dokumen.');
        }

        if (!$document->hasUpload()) {
            return back()->with('error', 'Dokumen belum dimuat naik.');
        }

        if (is_null($permohonan->perjanjian_submitted_at)) {
            return back()->with('error', 'Dokumen belum dihantar secara rasmi oleh peserta.');
        }

        $validated = $request->validate([
            'action' => 'required|in:lulus,tolak',
            'verification_note' => 'nullable|string|max:1000',
        ]);

        if ($validated['action'] === 'tolak' && empty(trim((string) ($validated['verification_note'] ?? '')))) {
            return back()->with('error', 'Catatan penolakan wajib diisi apabila dokumen ditolak.');
        }

        $document->update([
            'verification_status' => $validated['action'],
            'verification_note' => $validated['verification_note'] ?? null,
            'verified_at' => now(),
            'verified_by' => Auth::id(),
        ]);

        $this->syncPermohonanStatus($permohonan->fresh('perjanjianDocuments'));

        return back()->with('success', 'Status dokumen berjaya dikemaskini.');
    }

    public function downloadUploaded(Permohonan $permohonan, PerjanjianDocument $document)
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);
        $this->ensureDocumentOwnership($permohonan, $document);

        if (!$document->hasUpload()) {
            abort(404, 'Dokumen belum dimuat naik.');
        }

        if (!Storage::disk('local')->exists($document->uploaded_file_path)) {
            abort(404, 'Fail dokumen tidak ditemui di storan.');
        }

        $downloadName = sprintf(
            'Signed_%s_%s.pdf',
            $this->slugify($document->document_name),
            $permohonan->id
        );

        return response()->download(Storage::disk('local')->path($document->uploaded_file_path), $downloadName);
    }

    public function previewUploaded(Permohonan $permohonan, PerjanjianDocument $document)
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);
        $this->ensureDocumentOwnership($permohonan, $document);

        if (!$document->hasUpload()) {
            abort(404, 'Dokumen belum dimuat naik.');
        }

        if (!Storage::disk('local')->exists($document->uploaded_file_path)) {
            abort(404, 'Fail dokumen tidak ditemui di storan.');
        }

        $safeName = sprintf(
            'Preview_%s_%s.pdf',
            $this->slugify($document->document_name),
            $permohonan->id
        );

        return response()->file(Storage::disk('local')->path($document->uploaded_file_path), [
            'Content-Type' => $document->uploaded_mime ?: 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$safeName.'"',
        ]);
    }

    public function submitParticipantDocuments(Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);

        if (Auth::user()?->role !== 'participant') {
            return back()->with('error', 'Hanya peserta boleh menghantar dokumen perjanjian.');
        }

        $this->ensureDocumentsInitialized($permohonan);

        $documents = $permohonan->perjanjianDocuments()
            ->whereIn('document_key', $this->definitionKeys())
            ->get();
        $participantDocs = $documents->where('required_uploader', 'participant');
        $allParticipantUploaded = $participantDocs->every(fn (PerjanjianDocument $doc) => $doc->hasUpload());

        if (!$allParticipantUploaded) {
            return back()->with('error', 'Sila muat naik semua dokumen peserta sebelum menghantar.');
        }

        if (is_null($permohonan->perjanjian_submitted_at)) {
            $permohonan->update(['perjanjian_submitted_at' => now()]);
        }

        $this->syncPermohonanStatus($permohonan->fresh('perjanjianDocuments'));

        return back()->with('success', 'Dokumen perjanjian berjaya dihantar untuk semakan.');
    }

    private function ensureDocumentsInitialized(Permohonan $permohonan): void
    {
        foreach (PerjanjianDocument::DEFINITIONS as $definition) {
            PerjanjianDocument::firstOrCreate(
                [
                    'permohonan_id' => $permohonan->id,
                    'document_key' => $definition['key'],
                ],
                [
                    'document_name' => $definition['name'],
                    'template_filename' => $definition['template'],
                    'required_uploader' => $definition['required_uploader'],
                ]
            );
        }

        PerjanjianDocument::query()
            ->where('permohonan_id', $permohonan->id)
            ->whereNotIn('document_key', $this->definitionKeys())
            ->delete();
    }

    private function ensureDocumentOwnership(Permohonan $permohonan, PerjanjianDocument $document): void
    {
        if ((int) $document->permohonan_id !== (int) $permohonan->id) {
            abort(404);
        }
    }

    private function syncPermohonanStatus(Permohonan $permohonan): void
    {
        $documents = $permohonan->perjanjianDocuments
            ->whereIn('document_key', $this->definitionKeys());

        $participantDocs = $documents->where('required_uploader', 'participant');

        $allParticipantUploaded = $participantDocs->every(fn (PerjanjianDocument $doc) => $doc->hasUpload());
        $participantSubmitted = !is_null($permohonan->perjanjian_submitted_at);
        $allUploaded = $participantDocs->every(fn (PerjanjianDocument $doc) => $doc->hasUpload());
        $hasRejected = $documents->contains(fn (PerjanjianDocument $doc) => $doc->verification_status === 'tolak');
        $allVerified = $participantDocs->every(fn (PerjanjianDocument $doc) => $doc->verification_status === 'lulus');

        $newStatus = 'Menunggu Dokumen Perjanjian';

        if ($hasRejected) {
            $newStatus = 'Ditolak (Pembetulan)';
        } elseif (!$allParticipantUploaded || !$participantSubmitted) {
            $newStatus = 'Menunggu Dokumen Perjanjian';
        } elseif ($allUploaded && $allVerified) {
            $newStatus = 'Selesai Perjanjian';
        } elseif ($allUploaded) {
            $newStatus = 'Semakan Perjanjian';
        }

        if ($permohonan->status !== $newStatus) {
            StatusHistory::create([
                'permohonan_id' => $permohonan->id,
                'old_status' => $permohonan->status,
                'new_status' => $newStatus,
                'changed_by' => Auth::id(),
                'created_at' => now(),
            ]);

            $permohonan->update(['status' => $newStatus]);
        }
    }

    private function documentSortIndex(string $key): int
    {
        foreach (PerjanjianDocument::DEFINITIONS as $index => $definition) {
            if ($definition['key'] === $key) {
                return $index;
            }
        }

        return 999;
    }

    private function slugify(string $value): string
    {
        $cleaned = preg_replace('/[^A-Za-z0-9]+/', '_', $value) ?? '';

        return trim($cleaned, '_');
    }

    private function definitionKeys(): array
    {
        return array_column(PerjanjianDocument::DEFINITIONS, 'key');
    }

    private function ensureModuleAccessAllowed(Permohonan $permohonan): void
    {
        if (Auth::user()?->role !== 'participant') {
            return;
        }

        abort_unless(in_array($permohonan->status, [
            'Diluluskan',
            'Menunggu Dokumen Perjanjian',
            'Semakan Perjanjian',
            'Ditolak (Pembetulan)',
            'Selesai Perjanjian',
        ]), 403, 'Modul Perjanjian hanya boleh diakses selepas permohonan diluluskan.');
    }
}
