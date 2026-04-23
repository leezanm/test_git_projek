<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\SerahanDocument;
use App\Models\StatusHistory;
use App\Models\User;
use App\Notifications\SerahanSahkanKetuaPmo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SerahanDokumenController extends Controller
{
	public function index(Request $request, Permohonan $permohonan): View|JsonResponse
	{
		$this->authorize('view', $permohonan);
		$this->ensureModuleAccessAllowed($permohonan);
		$this->ensureDocumentsInitialized($permohonan);

		$role = Auth::user()?->role;

		$activeMilestone = $this->resolveCurrentMilestone($permohonan);
		$selectedMilestone = $this->resolveSelectedMilestone($request, $activeMilestone);

		$documents = $permohonan->serahanDocuments()
			->where('milestone', $selectedMilestone)
			->whereIn('document_key', $this->definitionKeys())
			->with(['uploader', 'verifier'])
			->get()
			->sortBy(fn (SerahanDocument $doc) => $this->documentSortIndex($doc->document_key))
			->values();

		$watchSignature = $this->watchSignature($permohonan, $documents, $selectedMilestone, $activeMilestone);

		if ($request->expectsJson() || $request->boolean('watch')) {
			return response()->json([
				'watch_signature' => $watchSignature,
				'status' => $permohonan->status,
				'selected_milestone' => $selectedMilestone,
				'active_milestone' => $activeMilestone,
			]);
		}

		return view('serahan-dokumen.index', [
			'permohonan' => $permohonan,
			'documents' => $documents,
			'currentMilestone' => $selectedMilestone,
			'activeMilestone' => $activeMilestone,
			'isInteractiveMilestone' => $selectedMilestone === $activeMilestone,
			'isStaff' => $role !== 'participant',
			'canVerifySerahan' => $role === 'sekretariat',
			'sekretariatSubmittedAt' => $this->milestoneSecretariatSubmittedAt($permohonan, $selectedMilestone),
			'watchSignature' => $watchSignature,
		]);
	}

	public function downloadTemplate(Permohonan $permohonan, SerahanDocument $document)
	{
		$this->authorize('view', $permohonan);
		$this->ensureModuleAccessAllowed($permohonan);
		$this->ensureDocumentOwnership($permohonan, $document);

		if (empty($document->template_filename)) {
			abort(404, 'Template dokumen tidak ditemui.');
		}

		$templatePath = base_path('modulSerahanDokumenTemplates'.DIRECTORY_SEPARATOR.$this->milestoneFolder($document->milestone).DIRECTORY_SEPARATOR.$document->template_filename);
		if (!file_exists($templatePath)) {
			abort(404, 'Fail template tidak wujud dalam folder template.');
		}

		$downloadName = sprintf(
			'Template_Milestone_%s_%s_%s.%s',
			$document->milestone,
			$this->slugify($document->document_name),
			$permohonan->id,
			pathinfo($document->template_filename, PATHINFO_EXTENSION)
		);

		return response()->download($templatePath, $downloadName);
	}

	public function uploadDocument(Request $request, Permohonan $permohonan, SerahanDocument $document): RedirectResponse|JsonResponse
	{
		$this->authorize('view', $permohonan);
		$this->ensureModuleAccessAllowed($permohonan);
		$this->ensureDocumentOwnership($permohonan, $document);

		$currentMilestone = $this->resolveCurrentMilestone($permohonan);

		if ((int) $document->milestone !== $currentMilestone) {
			return $this->uploadErrorResponse($request, 'Dokumen ini bukan untuk milestone semasa.');
		}

		if ($document->required_uploader !== 'participant') {
			return $this->uploadErrorResponse($request, 'Dokumen ini bukan untuk muat naik peserta.');
		}

		if (Auth::user()?->role !== 'participant') {
			return $this->uploadErrorResponse($request, 'Hanya peserta boleh memuat naik dokumen ini.', 403);
		}

		$validated = $request->validate([
			'file' => 'required|file|mimes:pdf|max:10240',
		]);

		$storedPath = $validated['file']->store('serahan-dokumen/'.$permohonan->id.'/milestone-'.$document->milestone, 'local');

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

		$this->resetMilestoneSubmission($permohonan, $document->milestone);

		$permohonan = $permohonan->fresh('serahanDocuments');
		$this->syncPermohonanStatus($permohonan);

		if ($request->expectsJson()) {
			$document = $document->fresh();

			return response()->json([
				'message' => 'Dokumen berjaya dimuat naik.',
				'document' => $this->documentPayload($permohonan, $document),
				'stats' => $this->statsPayload($permohonan->fresh('serahanDocuments'), $currentMilestone),
			]);
		}

		return back()->with('success', 'Dokumen berjaya dimuat naik.');
	}

	public function verifyDocument(Request $request, Permohonan $permohonan, SerahanDocument $document): RedirectResponse|JsonResponse
	{
		$this->authorize('view', $permohonan);
		$this->ensureModuleAccessAllowed($permohonan);
		$this->ensureDocumentOwnership($permohonan, $document);

		$role = Auth::user()?->role;

		if ($role !== 'sekretariat') {
			$message = 'Hanya sekretariat boleh mengesahkan dokumen serahan.';
			if ($request->expectsJson()) {
				return response()->json(['message' => $message], 403);
			}
			return back()->with('error', $message);
		}

		if (!$document->hasUpload()) {
			$message = 'Dokumen belum dimuat naik.';
			if ($request->expectsJson()) {
				return response()->json(['message' => $message], 422);
			}
			return back()->with('error', $message);
		}

		if ($document->required_uploader !== 'participant') {
			$message = 'Hanya dokumen peserta boleh disahkan.';
			if ($request->expectsJson()) {
				return response()->json(['message' => $message], 403);
			}
			return back()->with('error', $message);
		}

		if (is_null($this->milestoneSubmittedAt($permohonan, $document->milestone))) {
			$message = 'Dokumen belum dihantar secara rasmi oleh peserta.';
			if ($request->expectsJson()) {
				return response()->json(['message' => $message], 422);
			}
			return back()->with('error', $message);
		}

		$validated = $request->validate([
			'action' => 'required|in:lulus,tolak',
			'verification_note' => 'nullable|string|max:1000',
		]);

		if ($validated['action'] === 'tolak' && empty(trim((string) ($validated['verification_note'] ?? '')))) {
			$message = 'Catatan penolakan wajib diisi apabila dokumen ditolak.';
			if ($request->expectsJson()) {
				return response()->json(['message' => $message], 422);
			}
			return back()->with('error', $message);
		}

		$document->update([
			'verification_status' => $validated['action'],
			'verification_note' => $validated['verification_note'] ?? null,
			'verified_at' => now(),
			'verified_by' => Auth::id(),
		]);

		$permohonan = $permohonan->fresh('serahanDocuments');

		$this->syncPermohonanStatus($permohonan);

		if ($request->expectsJson()) {
			$document = $document->fresh();
			$permohonan = $permohonan->fresh('serahanDocuments');
			$currentMilestone = $this->resolveCurrentMilestone($permohonan);
			$documents = $permohonan->serahanDocuments()
				->where('milestone', $currentMilestone)
				->whereIn('document_key', $this->definitionKeys())
				->get();
			$participantDocs = $documents->where('required_uploader', 'participant');
			$participantSubmitted = !is_null($this->milestoneSubmittedAt($permohonan, $currentMilestone));
			$allParticipantLulus = $participantDocs->isNotEmpty()
				&& $participantDocs->every(fn (SerahanDocument $doc) => $doc->verification_status === 'lulus');
			$canSahkanToKetuaPmo = Auth::user()?->role === 'sekretariat'
				&& $participantSubmitted
				&& $allParticipantLulus;

			return response()->json([
				'message' => 'Status dokumen berjaya dikemaskini.',
				'document' => $this->documentPayload($permohonan, $document),
				'stats' => $this->statsPayload($permohonan, $currentMilestone),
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
		abort_unless(in_array($permohonan->status, ['Semakan Serahan 50%', 'Semakan Serahan 100%'], true), 422, 'Tindakan tidak sah untuk status semasa.');

		$milestone = $this->resolveCurrentMilestone($permohonan);

		$participantDocs = $permohonan->serahanDocuments()
			->where('milestone', $milestone)
			->whereIn('document_key', $this->definitionKeys())
			->where('required_uploader', 'participant')
			->get();

		if (!$participantDocs->every(fn (SerahanDocument $doc) => $doc->verification_status === 'lulus')) {
			return back()->with('error', 'Semua dokumen peserta mesti disahkan Lulus sebelum menghantar kepada Ketua PMO.');
		}

		$this->setMilestoneSecretariatSubmission($permohonan, $milestone, now());

		StatusHistory::create([
			'permohonan_id' => $permohonan->id,
			'old_status' => $permohonan->status,
			'new_status' => $permohonan->status,
			'changed_by' => Auth::id(),
			'notes' => 'Sekretariat telah mengesahkan dokumen serahan milestone '.$milestone.'% kepada Ketua PMO.',
			'created_at' => now(),
		]);

		User::query()
			->where('role', 'ketua_pmo')
			->whereNotNull('email')
			->each(function (User $ketuaPmo) use ($permohonan, $milestone) {
				$ketuaPmo->notify(new SerahanSahkanKetuaPmo($permohonan, $milestone));
			});

		return back()->with('success', 'Pengesahan dokumen serahan milestone '.$milestone.'% berjaya dihantar kepada Ketua PMO.');
	}

	public function pengesahanKetuaPmo(Request $request, Permohonan $permohonan): RedirectResponse
	{
		$this->authorize('view', $permohonan);
		$this->ensureModuleAccessAllowed($permohonan);

		abort_unless(Auth::user()?->role === 'ketua_pmo', 403);
		abort_unless(in_array($permohonan->status, ['Semakan Serahan 50%', 'Semakan Serahan 100%'], true), 422, 'Tindakan tidak sah untuk status semasa.');

		$milestone = $this->resolveCurrentMilestone($permohonan);

		abort_unless(!is_null($this->milestoneSecretariatSubmittedAt($permohonan, $milestone)), 422, 'Sekretariat belum menghantar pengesahan kepada Ketua PMO.');

		$documents = $permohonan->serahanDocuments()
			->where('milestone', $milestone)
			->whereIn('document_key', $this->definitionKeys())
			->get();

		$participantDocs = $documents->where('required_uploader', 'participant');
		abort_unless($participantDocs->every(fn (SerahanDocument $doc) => $doc->verification_status === 'lulus'), 422, 'Semua dokumen mesti disahkan lulus oleh sekretariat terlebih dahulu.');

		$validated = $request->validate([
			'keputusan' => 'required|in:lulus,tolak',
			'ulasan' => 'required_if:keputusan,tolak|nullable|string|max:2000',
		]);

		$newStatus = $validated['keputusan'] === 'lulus'
			? ($milestone === 50 ? 'Menunggu Dokumen Serahan 100%' : 'Selesai Serahan Dokumen')
			: $this->statusTolak($milestone);

		$notes = $validated['keputusan'] === 'lulus'
			? ($validated['ulasan'] ?: 'Dokumen serahan diluluskan oleh Ketua PMO.')
			: $validated['ulasan'];

		$permohonan->update([
			'status' => $newStatus,
			'catatan_penolakan' => $validated['keputusan'] === 'tolak' ? $validated['ulasan'] : null,
		]);

		if ($validated['keputusan'] === 'tolak') {
			$this->setMilestoneSubmission($permohonan, $milestone, null);
			$this->setMilestoneSecretariatSubmission($permohonan, $milestone, null);
		}

		StatusHistory::create([
			'permohonan_id' => $permohonan->id,
			'old_status' => $this->statusSemakan($milestone),
			'new_status' => $newStatus,
			'changed_by' => Auth::id(),
			'notes' => $notes,
			'created_at' => now(),
		]);

		return back()->with(
			'success',
			$validated['keputusan'] === 'lulus'
				? 'Dokumen serahan telah diluluskan.'
				: 'Dokumen serahan telah dipulangkan untuk pembetulan.'
		);
	}

	public function downloadUploaded(Permohonan $permohonan, SerahanDocument $document)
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
			'Signed_M%s_%s_%s.pdf',
			$document->milestone,
			$this->slugify($document->document_name),
			$permohonan->id
		);

		return response()->download(Storage::disk('local')->path($document->uploaded_file_path), $downloadName);
	}

	public function previewUploaded(Permohonan $permohonan, SerahanDocument $document)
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
			'Preview_M%s_%s_%s.pdf',
			$document->milestone,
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
			return back()->with('error', 'Hanya peserta boleh menghantar dokumen serahan.');
		}

		$this->ensureDocumentsInitialized($permohonan);

		$currentMilestone = $this->resolveCurrentMilestone($permohonan);

		$documents = $permohonan->serahanDocuments()
			->where('milestone', $currentMilestone)
			->whereIn('document_key', $this->definitionKeys())
			->get();

		$participantDocs = $documents->where('required_uploader', 'participant');
		$allParticipantUploaded = $participantDocs->every(fn (SerahanDocument $doc) => $doc->hasUpload());

		if (!$allParticipantUploaded) {
			return back()->with('error', 'Sila muat naik semua dokumen peserta sebelum menghantar.');
		}

		$this->setMilestoneSubmission($permohonan, $currentMilestone, now());
		$this->syncPermohonanStatus($permohonan->fresh('serahanDocuments'));

		return back()->with('success', 'Dokumen serahan berjaya dihantar untuk semakan.');
	}

	private function ensureDocumentsInitialized(Permohonan $permohonan): void
	{
		foreach (SerahanDocument::DEFINITIONS as $definition) {
			SerahanDocument::firstOrCreate(
				[
					'permohonan_id' => $permohonan->id,
					'document_key' => $definition['key'],
				],
				[
					'milestone' => $definition['milestone'],
					'document_name' => $definition['name'],
					'template_filename' => $definition['template'],
					'required_uploader' => $definition['required_uploader'],
				]
			);
		}

		SerahanDocument::query()
			->where('permohonan_id', $permohonan->id)
			->whereNotIn('document_key', $this->definitionKeys())
			->delete();
	}

	private function ensureDocumentOwnership(Permohonan $permohonan, SerahanDocument $document): void
	{
		if ((int) $document->permohonan_id !== (int) $permohonan->id) {
			abort(404);
		}
	}

	private function syncPermohonanStatus(Permohonan $permohonan): void
	{
		$milestone = $this->resolveCurrentMilestone($permohonan);

		$documents = $permohonan->serahanDocuments
			->whereIn('document_key', $this->definitionKeys())
			->where('milestone', $milestone);

		$participantDocs = $documents->where('required_uploader', 'participant');

		$allParticipantUploaded = $participantDocs->every(fn (SerahanDocument $doc) => $doc->hasUpload());
		$participantSubmitted = !is_null($this->milestoneSubmittedAt($permohonan, $milestone));
		$allVerified = $participantDocs->every(fn (SerahanDocument $doc) => $doc->verification_status === 'lulus');
		$hasRejected = $documents->contains(fn (SerahanDocument $doc) => $doc->verification_status === 'tolak');

		$newStatus = $this->statusMenunggu($milestone);

		if ($hasRejected) {
			$newStatus = $this->statusTolak($milestone);
		} elseif (!$allParticipantUploaded || !$participantSubmitted) {
			$newStatus = $this->statusMenunggu($milestone);
		} elseif ($allParticipantUploaded && $allVerified) {
			$newStatus = $this->statusSemakan($milestone);
		} elseif ($allParticipantUploaded) {
			$newStatus = $this->statusSemakan($milestone);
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
		foreach (SerahanDocument::DEFINITIONS as $index => $definition) {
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
		return array_column(SerahanDocument::DEFINITIONS, 'key');
	}

	private function ensureModuleAccessAllowed(Permohonan $permohonan): void
	{
		if (Auth::user()?->role !== 'participant') {
			return;
		}

		$hasPerjanjianParticipantUploads = $permohonan->perjanjianDocuments()
			->whereIn('document_key', array_column(\App\Models\PerjanjianDocument::DEFINITIONS, 'key'))
			->where('required_uploader', 'participant')
			->whereNotNull('uploaded_file_path')
			->exists();

		$isPerjanjianCorrection = $permohonan->status === 'Ditolak (Pembetulan)'
			&& (!is_null($permohonan->perjanjian_submitted_at) || $hasPerjanjianParticipantUploads);

		$isAllowedStatus = in_array($permohonan->status, [
			'Menunggu Dokumen Perjanjian',
			'Menunggu Surat Tawaran',
			'Menunggu Surat Tawaran MKN',
			'Semakan Perjanjian',
			'Selesai Perjanjian',
			'Menunggu Dokumen Serahan 50%',
			'Semakan Serahan 50%',
			'Ditolak (Pembetulan Serahan 50%)',
			'Menunggu Dokumen Serahan 100%',
			'Semakan Serahan 100%',
			'Ditolak (Pembetulan Serahan 100%)',
			'Selesai Serahan Dokumen',
		], true) || $isPerjanjianCorrection;

		abort_unless($isAllowedStatus, 403, 'Fasa Serahan Dokumen belum boleh diakses pada status semasa.');
	}

	private function resolveSelectedMilestone(Request $request, int $defaultMilestone): int
	{
		$selected = (int) $request->query('milestone', $defaultMilestone);

		if (!in_array($selected, [50, 100], true)) {
			return $defaultMilestone;
		}

		return $selected;
	}

	private function resolveCurrentMilestone(Permohonan $permohonan): int
	{
		return match ($permohonan->status) {
			'Menunggu Dokumen Serahan 100%',
			'Semakan Serahan 100%',
			'Ditolak (Pembetulan Serahan 100%)',
			'Selesai Serahan Dokumen' => 100,
			default => 50,
		};
	}

	private function milestoneFolder(int $milestone): string
	{
		return $milestone.'% milestone';
	}

	private function statusMenunggu(int $milestone): string
	{
		return $milestone === 100 ? 'Menunggu Dokumen Serahan 100%' : 'Menunggu Dokumen Serahan 50%';
	}

	private function statusSemakan(int $milestone): string
	{
		return $milestone === 100 ? 'Semakan Serahan 100%' : 'Semakan Serahan 50%';
	}

	private function statusTolak(int $milestone): string
	{
		return $milestone === 100 ? 'Ditolak (Pembetulan Serahan 100%)' : 'Ditolak (Pembetulan Serahan 50%)';
	}

	private function milestoneSubmittedAt(Permohonan $permohonan, int $milestone)
	{
		return $milestone === 100 ? $permohonan->serahan_100_submitted_at : $permohonan->serahan_50_submitted_at;
	}

	private function milestoneSecretariatSubmittedAt(Permohonan $permohonan, int $milestone)
	{
		return $milestone === 100 ? $permohonan->serahan_100_sekretariat_submitted_at : $permohonan->serahan_50_sekretariat_submitted_at;
	}

	private function setMilestoneSubmission(Permohonan $permohonan, int $milestone, $value): void
	{
		if ($milestone === 100) {
			$permohonan->update(['serahan_100_submitted_at' => $value]);
			return;
		}

		$permohonan->update(['serahan_50_submitted_at' => $value]);
	}

	private function setMilestoneSecretariatSubmission(Permohonan $permohonan, int $milestone, $value): void
	{
		if ($milestone === 100) {
			$permohonan->update(['serahan_100_sekretariat_submitted_at' => $value]);
			return;
		}

		$permohonan->update(['serahan_50_sekretariat_submitted_at' => $value]);
	}

	private function resetMilestoneSubmission(Permohonan $permohonan, int $milestone): void
	{
		if ($milestone === 100 && !is_null($permohonan->serahan_100_submitted_at)) {
			$permohonan->update(['serahan_100_submitted_at' => null]);
		}

		if ($milestone === 50 && !is_null($permohonan->serahan_50_submitted_at)) {
			$permohonan->update(['serahan_50_submitted_at' => null]);
		}

		// Also reset sekretariat confirmation so they must re-confirm after any re-upload
		if ($milestone === 100 && !is_null($permohonan->serahan_100_sekretariat_submitted_at)) {
			$permohonan->update(['serahan_100_sekretariat_submitted_at' => null]);
		}

		if ($milestone === 50 && !is_null($permohonan->serahan_50_sekretariat_submitted_at)) {
			$permohonan->update(['serahan_50_sekretariat_submitted_at' => null]);
		}
	}

	private function uploadErrorResponse(Request $request, string $message, int $status = 422): RedirectResponse|JsonResponse
	{
		if ($request->expectsJson()) {
			return response()->json(['message' => $message], $status);
		}

		return back()->with('error', $message);
	}

	private function documentPayload(Permohonan $permohonan, SerahanDocument $document): array
	{
		return [
			'id' => $document->id,
			'status_key' => $this->documentStatusKey($permohonan, $document),
			'status_label' => $this->documentStatusLabel($permohonan, $document),
			'uploaded_at' => $document->uploaded_at?->format('d/m/Y H:i'),
			'uploaded_original_name' => $document->uploaded_original_name,
			'verification_note' => $document->verification_note,
			'preview_url' => $document->hasUpload()
				? route('serahan.document.preview', [$permohonan->id, $document->id])
				: null,
			'download_url' => $document->hasUpload()
				? route('serahan.document.download', [$permohonan->id, $document->id])
				: null,
		];
	}

	private function statsPayload(Permohonan $permohonan, int $milestone): array
	{
		// Use explicit query to ensure fresh data instead of relying on cached relationship
		$documents = $permohonan->serahanDocuments()
			->whereIn('document_key', $this->definitionKeys())
			->where('milestone', $milestone)
			->get();

		$participantDocs = $documents->where('required_uploader', 'participant');
		$participantUploaded = $participantDocs->filter(fn (SerahanDocument $doc) => $doc->hasUpload())->count();
		$participantTotal = $participantDocs->count();
		$isCorrectionStatus = in_array($permohonan->status, ['Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'], true);
		$isParticipantView = Auth::user()?->role === 'participant';
		$hasRejectedParticipantDoc = $participantDocs->contains(fn (SerahanDocument $doc) => $doc->verification_status === 'tolak');
		$isParticipantGlobalCorrectionView = $isParticipantView && $isCorrectionStatus && !$hasRejectedParticipantDoc;
		$verifiedCount = $isParticipantGlobalCorrectionView ? 0 : $documents->where('verification_status', 'lulus')->count();
		$rejectedCount = $isParticipantGlobalCorrectionView ? $participantTotal : $documents->where('verification_status', 'tolak')->count();
		$participantSubmittedAt = $this->milestoneSubmittedAt($permohonan, $milestone);
		$participantSubmitted = !is_null($participantSubmittedAt);

		if ($isParticipantView && $isCorrectionStatus) {
			$participantSubmitted = false;
			$participantSubmittedAt = null;
		}

		return [
			'uploaded_count' => $documents->filter(fn (SerahanDocument $doc) => $doc->hasUpload())->count(),
			'total_count' => $documents->count(),
			'verified_count' => $verifiedCount,
			'rejected_count' => $rejectedCount,
			'participant_uploaded' => $participantUploaded,
			'participant_total' => $participantTotal,
			'progress_percent' => $participantTotal > 0 ? round(($participantUploaded / $participantTotal) * 100) : 0,
			'all_participant_uploaded' => $participantTotal > 0 && $participantUploaded === $participantTotal,
			'participant_submitted' => $participantSubmitted,
			'participant_submitted_at' => $participantSubmittedAt?->format('d/m/Y H:i'),
		];
	}

	private function documentStatusKey(Permohonan $permohonan, SerahanDocument $document): string
	{
		if (!$document->uploaded_file_path) {
			return 'belum_muat_naik';
		}

		$isCorrectionStatus = in_array($permohonan->status, ['Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'], true);

		if (Auth::user()?->role === 'participant' && $isCorrectionStatus) {
			$hasRejectedParticipantDoc = $permohonan->serahanDocuments()
				->where('milestone', $document->milestone)
				->whereIn('document_key', $this->definitionKeys())
				->where('required_uploader', 'participant')
				->where('verification_status', 'tolak')
				->exists();

			if (!$hasRejectedParticipantDoc || $document->verification_status === 'tolak') {
				return 'perlu_pembetulan';
			}
		}

		if (Auth::user()?->role === 'participant' && $document->verification_status === 'tolak') {
			return 'perlu_pembetulan';
		}

		return match ($document->verification_status) {
			'lulus' => 'lulus',
			'tolak' => 'tolak',
			default => 'menunggu',
		};
	}

	private function documentStatusLabel(Permohonan $permohonan, SerahanDocument $document): string
	{
		return match ($this->documentStatusKey($permohonan, $document)) {
			'perlu_pembetulan' => 'Perlu Pembetulan',
			'lulus' => 'Lulus',
			'tolak' => 'Ditolak',
			'menunggu' => 'Dalam Semakan',
			default => 'Belum Muat Naik',
		};
	}

	private function watchSignature(Permohonan $permohonan, $documents, int $selectedMilestone, int $activeMilestone): string
	{
		$documentState = $documents->map(function (SerahanDocument $document) {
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
			$permohonan->serahan_50_submitted_at?->getTimestamp() ?? '',
			$permohonan->serahan_100_submitted_at?->getTimestamp() ?? '',
			$permohonan->serahan_50_sekretariat_submitted_at?->getTimestamp() ?? '',
			$permohonan->serahan_100_sekretariat_submitted_at?->getTimestamp() ?? '',
			$permohonan->catatan_penolakan ?? '',
			$selectedMilestone,
			$activeMilestone,
			$documentState,
		]));
	}
}
