<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PerjanjianDocument;
use App\Models\Permohonan;
use App\Models\StatusHistory;
use App\Notifications\PerjanjianSahkanKetuaPmo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PerjanjianController extends Controller
{
    public function index(Request $request, Permohonan $permohonan): View|JsonResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);

        $this->ensureDocumentsInitialized($permohonan);
        $this->syncSuratTawaranFromPermohonan($permohonan);

        $documents = $permohonan->perjanjianDocuments()
            ->whereIn('document_key', $this->definitionKeys())
            ->with(['uploader', 'verifier'])
            ->get()
            ->sortBy(fn (PerjanjianDocument $doc) => $this->documentSortIndex($doc->document_key))
            ->values();

        $hasRejectedDocuments = $documents->contains(fn (PerjanjianDocument $doc) => $doc->verification_status === 'tolak');
        $participantDocs = $documents->where('required_uploader', 'participant');
        $allParticipantVerified = $participantDocs->isNotEmpty()
            && $participantDocs->every(fn (PerjanjianDocument $doc) => $doc->verification_status === 'lulus');
        $canManagePerjanjianReview = Auth::user()?->role === 'sekretariat' && $permohonan->status === 'Semakan Perjanjian';
        $canSahkanToKetuaPmo = $canManagePerjanjianReview && $allParticipantVerified && !$hasRejectedDocuments;
        $perjanjianSecretariatSubmitted = !is_null($permohonan->perjanjian_sekretariat_submitted_at);
        $watchSignature = $this->watchSignature($permohonan, $documents);

        if ($request->expectsJson() || $request->boolean('watch')) {
            return response()->json([
                'watch_signature' => $watchSignature,
                'status' => $permohonan->status,
            ]);
        }

        return view('perjanjian.index', [
            'permohonan' => $permohonan,
            'documents' => $documents,
            'isStaff' => Auth::user()?->role !== 'participant',
            'canManagePerjanjianReview' => $canManagePerjanjianReview,
            'canSahkanToKetuaPmo' => $canSahkanToKetuaPmo,
            'hasRejectedDocuments' => $hasRejectedDocuments,
            'perjanjianSecretariatSubmitted' => $perjanjianSecretariatSubmitted,
            'perjanjianSecretariatSubmittedAt' => $permohonan->perjanjian_sekretariat_submitted_at,
            'watchSignature' => $watchSignature,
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

    public function uploadDocument(Request $request, Permohonan $permohonan, PerjanjianDocument $document): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);
        $this->ensureDocumentOwnership($permohonan, $document);

        if ($document->required_uploader === 'participant') {
            if (Auth::user()?->role !== 'participant') {
                return $this->uploadErrorResponse($request, 'Hanya peserta boleh memuat naik dokumen ini.', 403);
            }
        } elseif ($document->required_uploader === 'secretariat') {
            if (Auth::user()?->role !== 'sekretariat') {
                return $this->uploadErrorResponse($request, 'Hanya sekretariat boleh memuat naik dokumen ini.', 403);
            }

            if ($permohonan->status !== 'Menunggu Surat Tawaran') {
                return $this->uploadErrorResponse($request, 'Surat tawaran hanya boleh dimuat naik selepas kelulusan Ketua PMO.', 422);
            }
        } else {
            return $this->uploadErrorResponse($request, 'Dokumen ini tidak boleh dimuat naik untuk peranan semasa.', 422);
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

        // Participant must explicitly submit after participant files change.
        if ($document->required_uploader === 'participant' && !is_null($permohonan->perjanjian_submitted_at)) {
            $permohonan->update(['perjanjian_submitted_at' => null]);
        }

        $permohonan = $permohonan->fresh('perjanjianDocuments');

        $this->syncPermohonanStatus($permohonan);

        if ($request->expectsJson()) {
            $document = $document->fresh();

            return response()->json([
                'message' => 'Dokumen berjaya dimuat naik.',
                'document' => $this->documentPayload($permohonan, $document),
                'stats' => $this->statsPayload($permohonan->fresh('perjanjianDocuments')),
            ]);
        }

        return back()->with('success', 'Dokumen berjaya dimuat naik.');
    }

    public function verifyDocument(Request $request, Permohonan $permohonan, PerjanjianDocument $document): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);
        $this->ensureDocumentOwnership($permohonan, $document);

        if (Auth::user()?->role !== 'sekretariat') {
            return $this->uploadErrorResponse($request, 'Hanya sekretariat boleh mengesahkan dokumen.', 403);
        }

        if ($document->required_uploader !== 'participant') {
            return $this->uploadErrorResponse($request, 'Hanya dokumen peserta boleh disahkan.', 403);
        }

        if (!$document->hasUpload()) {
            return $this->uploadErrorResponse($request, 'Dokumen belum dimuat naik.');
        }

        if (is_null($permohonan->perjanjian_submitted_at)) {
            return $this->uploadErrorResponse($request, 'Dokumen belum dihantar secara rasmi oleh peserta.');
        }

        $validated = $request->validate([
            'action' => 'required|in:lulus,tolak',
            'verification_note' => 'nullable|string|max:1000',
        ]);

        if ($validated['action'] === 'tolak' && empty(trim((string) ($validated['verification_note'] ?? '')))) {
            return $this->uploadErrorResponse($request, 'Catatan penolakan wajib diisi apabila dokumen ditolak.');
        }

        $document->update([
            'verification_status' => $validated['action'],
            'verification_note' => $validated['verification_note'] ?? null,
            'verified_at' => now(),
            'verified_by' => Auth::id(),
        ]);

        $permohonan = $permohonan->fresh('perjanjianDocuments');

        $this->syncPermohonanStatus($permohonan);

        if ($request->expectsJson()) {
            $document = $document->fresh();
            $permohonan = $permohonan->fresh('perjanjianDocuments');
            $documents = $permohonan->perjanjianDocuments
                ->whereIn('document_key', $this->definitionKeys());
            $participantDocs = $documents->where('required_uploader', 'participant');
            $hasRejectedDocuments = $documents->contains(fn (PerjanjianDocument $doc) => $doc->verification_status === 'tolak');
            $allParticipantVerified = $participantDocs->isNotEmpty()
                && $participantDocs->every(fn (PerjanjianDocument $doc) => $doc->verification_status === 'lulus');
            $canSahkanToKetuaPmo = Auth::user()?->role === 'sekretariat'
                && $permohonan->status === 'Semakan Perjanjian'
                && $allParticipantVerified
                && !$hasRejectedDocuments;

            return response()->json([
                'message' => 'Status dokumen berjaya dikemaskini.',
                'document' => $this->documentPayload($permohonan, $document),
                'stats' => $this->statsPayload($permohonan),
                'can_sahkan_to_ketua_pmo' => $canSahkanToKetuaPmo,
            ]);
        }

        return back()->with('success', 'Status dokumen berjaya dikemaskini.');
    }

    public function sekretariatSahkan(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);

        abort_unless(Auth::user()?->role === 'sekretariat', 403, 'Hanya sekretariat boleh menghantar pengesahan ini.');
        abort_unless($permohonan->status === 'Semakan Perjanjian', 422, 'Tindakan tidak sah untuk status semasa.');

        $documents = $permohonan->perjanjianDocuments()
            ->whereIn('document_key', $this->definitionKeys())
            ->get();

        if ($documents->contains(fn (PerjanjianDocument $doc) => $doc->verification_status === 'tolak')) {
            return back()->with('error', 'Terdapat dokumen ditolak. Sila pulangkan kepada peserta untuk pembetulan sebelum hantar kepada Ketua PMO.');
        }

        $participantDocs = $documents->where('required_uploader', 'participant');

        if (!$participantDocs->every(fn (PerjanjianDocument $doc) => $doc->verification_status === 'lulus')) {
            return back()->with('error', 'Semua dokumen peserta mesti disahkan Lulus sebelum menghantar kepada Ketua PMO.');
        }

        $permohonan->update([
            'perjanjian_sekretariat_submitted_at' => now(),
            'status' => 'Menunggu Surat Tawaran MKN',
        ]);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => 'Semakan Perjanjian',
            'new_status' => 'Menunggu Surat Tawaran MKN',
            'changed_by' => Auth::id(),
            'notes' => 'Sekretariat telah mengesahkan semua dokumen perjanjian dan menghantar kepada Ketua PMO.',
            'created_at' => now(),
        ]);

        User::query()
            ->where('role', 'ketua_pmo')
            ->whereNotNull('email')
            ->each(function (User $ketuaPmo) use ($permohonan) {
                $ketuaPmo->notify(new PerjanjianSahkanKetuaPmo($permohonan));
            });

        return back()->with('success', 'Pengesahan dokumen perjanjian berjaya dihantar kepada Ketua PMO.');
    }

    public function returnFeedbackToParticipant(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);

        abort_unless(Auth::user()?->role === 'sekretariat', 403, 'Hanya sekretariat boleh menghantar maklum balas ini.');
        abort_unless($permohonan->status === 'Semakan Perjanjian', 422, 'Tindakan tidak sah untuk status semasa.');

        $documents = $permohonan->perjanjianDocuments()
            ->whereIn('document_key', $this->definitionKeys())
            ->get();

        abort_unless(
            $documents->contains(fn (PerjanjianDocument $doc) => $doc->verification_status === 'tolak'),
            422,
            'Tiada dokumen ditolak untuk dipulangkan kepada peserta.'
        );

        $validated = $request->validate([
            'catatan' => 'required|string|max:2000',
        ]);

        $oldStatus = $permohonan->status;

        $permohonan->update([
            'status' => 'Ditolak (Pembetulan)',
            'catatan_penolakan' => $validated['catatan'],
            'perjanjian_sekretariat_submitted_at' => null,
        ]);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => $oldStatus,
            'new_status' => 'Ditolak (Pembetulan)',
            'changed_by' => Auth::id(),
            'notes' => $validated['catatan'],
            'created_at' => now(),
        ]);

        return back()->with('success', 'Maklum balas telah dipulangkan kepada peserta untuk pembetulan dokumen perjanjian.');
    }

    public function pengesahanKetuaPmo(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('view', $permohonan);
        $this->ensureModuleAccessAllowed($permohonan);

        abort_unless(Auth::user()?->role === 'ketua_pmo', 403);
        abort_unless($permohonan->status === 'Menunggu Surat Tawaran MKN', 422, 'Tindakan tidak sah untuk status semasa.');

        $validated = $request->validate([
            'keputusan' => 'required|in:lulus,tolak',
            'ulasan' => 'required_if:keputusan,tolak|nullable|string|max:2000',
        ]);

        $documents = $permohonan->perjanjianDocuments()
            ->whereIn('document_key', $this->definitionKeys())
            ->get();
        $secretariatDocs = $documents->where('required_uploader', 'secretariat');
        $allSecretariatUploaded = $secretariatDocs->isNotEmpty()
            && $secretariatDocs->every(fn (PerjanjianDocument $doc) => $doc->hasUpload());

        $newStatus = $validated['keputusan'] === 'lulus'
            ? ($allSecretariatUploaded ? 'Selesai Perjanjian' : 'Menunggu Surat Tawaran')
            : 'Ditolak (Pembetulan)';

        $notes = $validated['keputusan'] === 'lulus'
            ? ($validated['ulasan'] ?: ($allSecretariatUploaded
                ? 'Dokumen perjanjian diluluskan oleh Ketua PMO dan fasa perjanjian selesai.'
                : 'Dokumen perjanjian diluluskan oleh Ketua PMO. Menunggu surat tawaran.'))
            : $validated['ulasan'];

        $permohonan->update([
            'status' => $newStatus,
            'catatan_penolakan' => $validated['keputusan'] === 'tolak' ? $validated['ulasan'] : null,
            'perjanjian_sekretariat_submitted_at' => $validated['keputusan'] === 'lulus'
                ? ($permohonan->perjanjian_sekretariat_submitted_at ?? now())
                : $permohonan->perjanjian_sekretariat_submitted_at,
        ]);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => 'Menunggu Surat Tawaran MKN',
            'new_status' => $newStatus,
            'changed_by' => Auth::id(),
            'notes' => $notes,
            'created_at' => now(),
        ]);

        return back()->with(
            'success',
            $validated['keputusan'] === 'lulus'
                ? ($allSecretariatUploaded
                    ? 'Dokumen perjanjian telah diluluskan dan fasa perjanjian selesai.'
                    : 'Dokumen perjanjian telah diluluskan dan dihantar ke fasa surat tawaran.')
                : 'Dokumen perjanjian telah dipulangkan untuk pembetulan.'
        );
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

    private function syncSuratTawaranFromPermohonan(Permohonan $permohonan): void
    {
        if (empty($permohonan->surat_tawaran_penawaran_path)) {
            return;
        }

        $doc = PerjanjianDocument::where('permohonan_id', $permohonan->id)
            ->where('document_key', 'surat_tawaran_mkn')
            ->first();

        if ($doc && empty($doc->uploaded_file_path)) {
            $doc->update([
                'uploaded_file_path'     => $permohonan->surat_tawaran_penawaran_path,
                'uploaded_original_name' => $permohonan->surat_tawaran_penawaran_nama,
                'uploaded_mime'          => 'application/pdf',
                'uploaded_at'            => $permohonan->surat_tawaran_penawaran_uploaded_at ?? now(),
                'uploaded_by'            => null,
                'verification_status'    => 'menunggu',
            ]);
        }
    }

    private function ensureDocumentsInitialized(Permohonan $permohonan): void
    {
        foreach (PerjanjianDocument::DEFINITIONS as $definition) {
            $document = PerjanjianDocument::firstOrCreate(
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

            $document->fill([
                'document_name' => $definition['name'],
                'template_filename' => $definition['template'],
                'required_uploader' => $definition['required_uploader'],
            ]);

            if ($document->isDirty(['document_name', 'template_filename', 'required_uploader'])) {
                $document->save();
            }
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
        $secretariatDocs = $documents->where('required_uploader', 'secretariat');
        $allSecretariatUploaded = $secretariatDocs->every(fn (PerjanjianDocument $doc) => $doc->hasUpload());
        $hasRejected = $documents->contains(fn (PerjanjianDocument $doc) => $doc->verification_status === 'tolak');
        $allVerified = $participantDocs->every(fn (PerjanjianDocument $doc) => $doc->verification_status === 'lulus');

        $newStatus = 'Menunggu Dokumen Perjanjian';

        if ($hasRejected) {
            $newStatus = 'Ditolak (Pembetulan)';
        } elseif (!$allParticipantUploaded || !$participantSubmitted) {
            $newStatus = 'Menunggu Dokumen Perjanjian';
        } elseif ($allUploaded && $allVerified && !is_null($permohonan->perjanjian_sekretariat_submitted_at) && !$allSecretariatUploaded) {
            $newStatus = $permohonan->status === 'Menunggu Surat Tawaran'
                ? 'Menunggu Surat Tawaran'
                : 'Menunggu Surat Tawaran MKN';
        } elseif ($allUploaded && $allVerified && !is_null($permohonan->perjanjian_sekretariat_submitted_at) && $allSecretariatUploaded) {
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

        $hasPerjanjianParticipantUploads = $permohonan->perjanjianDocuments()
            ->whereIn('document_key', $this->definitionKeys())
            ->where('required_uploader', 'participant')
            ->whereNotNull('uploaded_file_path')
            ->exists();

        $isPerjanjianCorrection = $permohonan->status === 'Ditolak (Pembetulan)'
            && (!is_null($permohonan->perjanjian_submitted_at) || $hasPerjanjianParticipantUploads);

        abort_unless(in_array($permohonan->status, [
            'Menunggu Dokumen Perjanjian',
            'Semakan Perjanjian',
            'Selesai Perjanjian',
            'Menunggu Dokumen Serahan 50%',
            'Semakan Serahan 50%',
            'Ditolak (Pembetulan Serahan 50%)',
            'Menunggu Dokumen Serahan 100%',
            'Semakan Serahan 100%',
            'Ditolak (Pembetulan Serahan 100%)',
            'Selesai Serahan Dokumen',
        ], true) || $isPerjanjianCorrection, 403, 'Fasa Perjanjian hanya boleh diakses selepas sekretariat mengaktifkan fasa perjanjian.');
    }

    private function uploadErrorResponse(Request $request, string $message, int $status = 422): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->with('error', $message);
    }

    private function documentPayload(Permohonan $permohonan, PerjanjianDocument $document): array
    {
        return [
            'id' => $document->id,
            'status_key' => $this->documentStatusKey($document),
            'status_label' => $this->documentStatusLabel($document),
            'uploaded_at' => $document->uploaded_at?->format('d/m/Y H:i'),
            'uploaded_original_name' => $document->uploaded_original_name,
            'verification_note' => $document->verification_note,
            'preview_url' => $document->hasUpload()
                ? route('perjanjian.document.preview', [$permohonan->id, $document->id])
                : null,
            'download_url' => $document->hasUpload()
                ? route('perjanjian.document.download', [$permohonan->id, $document->id])
                : null,
        ];
    }

    private function statsPayload(Permohonan $permohonan): array
    {
        // Use explicit query to ensure fresh data instead of relying on cached relationship
        $documents = $permohonan->perjanjianDocuments()
            ->whereIn('document_key', $this->definitionKeys())
            ->get();
        $participantDocs = $documents->where('required_uploader', 'participant');
        $participantUploaded = $participantDocs->filter(fn (PerjanjianDocument $doc) => $doc->hasUpload())->count();
        $participantTotal = $participantDocs->count();

        return [
            'uploaded_count' => $participantUploaded,
            'total_count' => $participantTotal,
            'verified_count' => $documents->where('verification_status', 'lulus')->count(),
            'rejected_count' => $documents->where('verification_status', 'tolak')->count(),
            'participant_uploaded' => $participantUploaded,
            'participant_total' => $participantTotal,
            'secretariat_uploaded' => $documents->where('required_uploader', 'secretariat')->filter(fn (PerjanjianDocument $doc) => $doc->hasUpload())->count(),
            'secretariat_total' => $documents->where('required_uploader', 'secretariat')->count(),
            'progress_percent' => $participantTotal > 0 ? round(($participantUploaded / $participantTotal) * 100) : 0,
            'all_participant_uploaded' => $participantTotal > 0 && $participantUploaded === $participantTotal,
            'participant_submitted' => !is_null($permohonan->perjanjian_submitted_at),
            'participant_submitted_at' => $permohonan->perjanjian_submitted_at?->format('d/m/Y H:i'),
        ];
    }

    private function documentStatusKey(PerjanjianDocument $document): string
    {
        if (!$document->uploaded_file_path) {
            return 'belum_muat_naik';
        }

        return match ($document->verification_status) {
            'lulus' => 'lulus',
            'tolak' => 'tolak',
            default => 'menunggu',
        };
    }

    private function documentStatusLabel(PerjanjianDocument $document): string
    {
        return match ($this->documentStatusKey($document)) {
            'lulus' => 'Lulus',
            'tolak' => 'Ditolak',
            'menunggu' => 'Dalam Semakan',
            default => 'Belum Muat Naik',
        };
    }

    private function watchSignature(Permohonan $permohonan, $documents): string
    {
        $documentState = $documents->map(function (PerjanjianDocument $document) {
            return implode(':', [
                $document->id,
                $document->verification_status ?? '',
                $document->uploaded_file_path ?? '',
                $document->uploaded_at?->getTimestamp() ?? '',
                $document->updated_at?->getTimestamp() ?? '',
                $document->verification_note ?? '',
            ]);
        })->implode('|');

        return hash('sha256', implode('|', [
            $permohonan->status,
            $permohonan->updated_at?->getTimestamp() ?? '',
            $permohonan->perjanjian_submitted_at?->getTimestamp() ?? '',
            $permohonan->perjanjian_sekretariat_submitted_at?->getTimestamp() ?? '',
            $permohonan->catatan_penolakan ?? '',
            $documentState,
        ]));
    }
}
