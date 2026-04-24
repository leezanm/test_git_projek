<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\AhliProjek;
use App\Models\KategoriCadangan;
use App\Models\KategoriSyarikat;
use App\Models\PerjanjianDocument;
use App\Models\StatusHistory;
use App\Models\TahapTrl;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PermohonanController extends Controller
{
    private const DOKUMEN_UPLOAD_FIELDS = [
        'dokumen_profil_syarikat',
        'dokumen_ssm',
        'dokumen_cadangan_penuh',
        'dokumen_garis_masa',
        'dokumen_jadual_perancangan',
        'tandatangan_digital',
    ];

    private const DOKUMEN_LABELS = [
        'dokumen_profil_syarikat' => 'Profil-Syarikat',
        'dokumen_ssm' => 'Dokumen-SSM',
        'dokumen_cadangan_penuh' => 'Cadangan-Penuh',
        'dokumen_garis_masa' => 'Garis-Masa-Projek',
        'dokumen_jadual_perancangan' => 'Jadual-Perancangan',
        'tandatangan_digital' => 'Tandatangan-Digital',
    ];

    /**
     * Papar senaraian permohonan
     */
    public function index(): View
    {
        $query = Permohonan::query();

        $filterGroups = [
            'fasa_permohonan' => [
                'label' => 'Fasa Permohonan',
                'statuses' => ['Draf', 'Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan', 'Diluluskan', 'Ditolak'],
            ],
            'fasa_perjanjian' => [
                'label' => 'Fasa Perjanjian',
                'statuses' => ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'],
            ],
            'fasa_serahan_50' => [
                'label' => 'Fasa Serahan Dokumen 50% Milestone',
                'statuses' => ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)'],
            ],
            'fasa_serahan_100' => [
                'label' => 'Fasa Serahan Dokumen 100% Milestone',
                'statuses' => ['Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'],
            ],
            'baru' => [
                'label' => 'Permohonan Baru',
                'statuses' => ['Baru'],
            ],
            'sedang_diproses' => [
                'label' => 'Sedang Diproses',
                'statuses' => ['Sedang Diproses'],
            ],
            'dokumen_perjanjian' => [
                'label' => 'Dokumen Menunggu Tindakan Peserta',
                'statuses' => ['Menunggu Dokumen Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Menunggu Dokumen Serahan 100%'],
            ],
            'submitted' => [
                'label' => 'Peserta Submit Permohonan',
                'statuses' => ['Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'],
            ],
            'surat_tawaran' => [
                'label' => 'Bersedia Terima Surat Tawaran',
                'statuses' => ['Diluluskan', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran'],
            ],
            'ketua_pmo_pengesahan' => [
                'label' => 'Fasa Menunggu Pengesahan Ketua PMO',
                'statuses' => ['Menunggu Pengesahan', 'Menunggu Surat Tawaran MKN', 'Semakan Serahan 50%', 'Semakan Serahan 100%'],
            ],
            'permohonan_pengesahan' => [
                'label' => 'Fasa Permohonan Menunggu Pengesahan Ketua PMO',
                'statuses' => ['Menunggu Pengesahan'],
            ],
            'menunggu_surat_tawaran' => [
                'label' => 'Kes Menunggu Surat Tawaran',
                'statuses' => ['Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'],
            ],
            'selesai_fasa' => [
                'label' => 'Kes Selesai Fasa',
                'statuses' => ['Selesai Perjanjian', 'Selesai Serahan Dokumen'],
            ],
            'perjanjian_semakan' => [
                'label' => 'Fasa Perjanjian Untuk Semakan',
                'statuses' => ['Semakan Perjanjian'],
            ],
            'serahan_semakan' => [
                'label' => 'Fasa Serahan Dokumen Untuk Semakan',
                'statuses' => ['Semakan Serahan 50%', 'Semakan Serahan 100%'],
            ],
            'perlu_pembetulan' => [
                'label' => 'Kes Perlu Pembetulan',
                'statuses' => ['Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'],
            ],
        ];

        if (Auth::user()?->role === 'participant') {
            $query->where('user_id', Auth::id());
        }

        if (in_array(Auth::user()?->role, ['sekretariat', 'ketua_pmo', 'pengarah'], true)) {
            $query->where('status', '!=', 'Draf');
        }

        $activeFilterKey = request()->string('status_group')->toString();
        if ($activeFilterKey !== '' && isset($filterGroups[$activeFilterKey])) {
            if ($activeFilterKey === 'ketua_pmo_pengesahan') {
                $query->where(function ($builder) {
                    $builder->whereIn('status', ['Menunggu Pengesahan', 'Menunggu Surat Tawaran MKN'])
                        ->orWhere(function ($serahan50) {
                            $serahan50->where('status', 'Semakan Serahan 50%')
                                ->whereNotNull('serahan_50_sekretariat_submitted_at');
                        })
                        ->orWhere(function ($serahan100) {
                            $serahan100->where('status', 'Semakan Serahan 100%')
                                ->whereNotNull('serahan_100_sekretariat_submitted_at');
                        });
                });
            } else {
                $query->whereIn('status', $filterGroups[$activeFilterKey]['statuses']);
            }
        }

        if (Auth::user()?->role === 'participant') {
            $query->latest();
        } else {
            $query->orderByLatestActivity();
        }

        $permohonan = $query->paginate(10)->withQueryString();

        $activeFilterLabel = $filterGroups[$activeFilterKey]['label'] ?? null;

        return view('permohonan.index', compact('permohonan', 'filterGroups', 'activeFilterKey', 'activeFilterLabel'));
    }

    /**
     * Papar borang permohonan baru
     */
    public function create()
    {
        $this->authorize('create', Permohonan::class);

        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();

        // Check if participant already has an application
        if ($currentUser && $currentUser->role === 'participant') {
            $existingApplication = $currentUser->permohonan()->first();
            if ($existingApplication) {
                return redirect()->route('dashboard')
                    ->with('warning', 'Anda hanya boleh membuat satu permohonan. Sila kemaskini permohonan sedia ada anda.');
            }
        }

        $kategoriSyarikat = KategoriSyarikat::activeOptions();
        $tahapTRL = TahapTrl::activeOptions();
        $kategoriCadangan = KategoriCadangan::activeOptions();
        $skopProjek = Permohonan::skopProjekOptions();

        return view('permohonan.create', compact('kategoriSyarikat', 'tahapTRL', 'kategoriCadangan', 'skopProjek'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Permohonan::class);
        $submitAction = $request->input('submit_action', 'simpan');

        $noPendaftaranSyarikat = Auth::user()?->no_ssm;

        // Prevent duplicate company registration number from hitting DB unique constraint.
        if ($noPendaftaranSyarikat && Permohonan::query()->where('no_pendaftaran_syarikat', $noPendaftaranSyarikat)->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'no_pendaftaran_syarikat' => 'No. Pendaftaran Syarikat (SSM) ini telah digunakan dalam permohonan sedia ada.',
                ]);
        }

        $kategoriSyarikat = KategoriSyarikat::activeOptions();
        $tahapTRL = TahapTrl::activeOptions();
        $kategoriCadangan = KategoriCadangan::activeOptions();

        $validated = $request->validate([
            'tahun_penubuhan' => 'required|integer|min:1900|max:' . date('Y'),
            'alamat_syarikat' => 'required|string',
            'kategori_syarikat' => ['required', 'string', Rule::in($kategoriSyarikat)],
            'bidang_perniagaan' => 'required|string',
            'ketua_nama' => 'required|string|max:255',
            'ketua_nokp' => 'required|string|max:12',
            'ketua_jawatan' => 'required|string',
            'ketua_emel' => 'required|email',
            'ketua_telefon' => 'required|string',
            'ketua_hp' => 'required|string',
            'tahun_bulan_penglibatan' => 'nullable|required_without_all:tempoh_tahun_penglibatan,tempoh_bulan_penglibatan|regex:/^\d+\/\d+$/',
            'tempoh_tahun_penglibatan' => 'nullable|integer|min:0',
            'tempoh_bulan_penglibatan' => 'nullable|integer|min:0|max:12',
            'pengalaman_teknologi_kuantum' => 'nullable|string',
            'tahun_penglibatan.*' => 'nullable|integer|min:0|max:' . date('Y'),
            'nama_projek.*' => 'nullable|string|max:255',
            'status_projek.*' => 'nullable|in:Aktif,Tidak Aktif,Selesai',
            'tajuk_cadangan' => 'required|string|max:255',
            'tahap_trl' => ['required', 'string', Rule::in(array_keys($tahapTRL))],
            'skop_projek' => 'required|array|min:1',
            'skop_projek.*' => ['required', 'string', Rule::in(Permohonan::skopProjekOptions())],
            'objektif_projek' => 'required|string',
            'hasil_dijangka' => 'required|string',
            'kategori_cadangan' => ['required', 'string', Rule::in($kategoriCadangan)],
            'perlukan_geran' => 'required|boolean',
            'jumlah_geran' => 'nullable|numeric|min:0',
            'sumber_sokongan' => 'nullable|string',
            'keperluan_khas' => 'nullable|string',
            'nama_penandatangan' => 'required|string|max:255',
            'jawatan_penandatangan' => 'required|string',
            'dokumen_profil_syarikat' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_ssm' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_cadangan_penuh' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_garis_masa' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_jadual_perancangan' => 'required|file|mimes:pdf|max:5120',
            'tandatangan_digital' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'ahli_nama.*' => 'nullable|string|max:255',
            'ahli_nokp.*' => 'nullable|string|max:12',
            'ahli_jawatan.*' => 'nullable|string',
            'ahli_emel.*' => 'nullable|email',
            'ahli_hp.*' => 'nullable|string',
            'ahli_cv.*' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if (empty($validated['tahun_bulan_penglibatan']) && isset($validated['tempoh_tahun_penglibatan'], $validated['tempoh_bulan_penglibatan'])) {
            $validated['tahun_bulan_penglibatan'] = $validated['tempoh_tahun_penglibatan'] . '/' . $validated['tempoh_bulan_penglibatan'];
        }

        // Ensure uploaded files are stored via Storage::store(), not written directly into DB.
        foreach (self::DOKUMEN_UPLOAD_FIELDS as $dokumenField) {
            unset($validated[$dokumenField]);
        }

        // Parse tahun/bulan format
        [$tahun, $bulan] = explode('/', $validated['tahun_bulan_penglibatan']);

        $validated['user_id'] = Auth::id();
        $validated['nama_syarikat'] = Auth::user()?->company_name;
        $validated['no_pendaftaran_syarikat'] = $noPendaftaranSyarikat;
        $validated['status'] = $submitAction === 'hantar' ? 'Baru' : 'Draf';
        $validated['tahun_penglibatan'] = (int)$tahun;
        $validated['bulan_penglibatan'] = (int)$bulan;
        $validated['skop_projek'] = array_values($validated['skop_projek']);

        // Remove the combined field before inserting
        unset($validated['tahun_bulan_penglibatan']);
        unset($validated['tempoh_tahun_penglibatan'], $validated['tempoh_bulan_penglibatan']);

        // Collect project data
        $projects = [];
        if ($request->has('nama_projek')) {
            for ($i = 0; $i < count($request->nama_projek); $i++) {
                if (!empty($request->nama_projek[$i])) {
                    $projects[] = [
                        'tahun' => $request->tahun_penglibatan[$i] ?? null,
                        'nama' => $request->nama_projek[$i],
                        'status' => $request->status_projek[$i] ?? null
                    ];
                }
            }
        }

        if (!empty($projects)) {
            $validated['projects_data'] = $projects;
        }

        try {
            $permohonan = Permohonan::create($validated);
        } catch (UniqueConstraintViolationException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'no_pendaftaran_syarikat' => 'No. Pendaftaran Syarikat (SSM) ini telah digunakan dalam permohonan sedia ada.',
                ]);
        }

        $this->syncDokumenUploads($request, $permohonan);

        // Record initial status history
        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => null,
            'new_status' => $validated['status'],
            'changed_by' => Auth::id(),
            'created_at' => now(),
        ]);

        // Simpan ahli projek
        $cvFiles = $request->file('ahli_cv') ?? [];
        if ($request->has('ahli_nama')) {
            for ($i = 0; $i < count($request->ahli_nama); $i++) {
                if ($request->ahli_nama[$i]) {
                    $cvPath = null;
                    if (isset($cvFiles[$i]) && $cvFiles[$i] instanceof \Illuminate\Http\UploadedFile && $cvFiles[$i]->isValid()) {
                        $cvPath = $this->storeUploadedFile($cvFiles[$i], "cv-ahli/{$permohonan->id}");
                    }
                    AhliProjek::create([
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->ahli_nama[$i],
                        'nokp' => $request->ahli_nokp[$i] ?? null,
                        'jawatan' => $request->ahli_jawatan[$i] ?? null,
                        'emel' => $request->ahli_emel[$i] ?? null,
                        'hp' => $request->ahli_hp[$i] ?? null,
                        'cv_path' => $cvPath,
                    ]);
                }
            }
        }

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', $submitAction === 'hantar'
                ? 'Permohonan berjaya dihantar.'
                : 'Permohonan berjaya disimpan sebagai draf.');
    }

    /**
     * Papar permohonan
     */
    public function show(Permohonan $permohonan): View
    {
        $this->authorize('view', $permohonan);

        $viewer = Auth::user();
        if ($viewer && $viewer->role === 'sekretariat' && $permohonan->status === 'Baru') {
            $permohonan->update(['status' => 'Sedang Diproses']);

            StatusHistory::create([
                'permohonan_id' => $permohonan->id,
                'old_status' => 'Baru',
                'new_status' => 'Sedang Diproses',
                'changed_by' => $viewer->id,
                'created_at' => now(),
            ]);
        }

        return view('permohonan.show', compact('permohonan'));
    }

    /**
     * Papar borang edit permohonan
     */
    public function edit(Permohonan $permohonan): View
    {
        $this->authorize('update', $permohonan);

        $kategoriSyarikat = KategoriSyarikat::activeOptions();
        $tahapTRL = TahapTrl::activeOptions();
        $kategoriCadangan = KategoriCadangan::activeOptions();
        $skopProjek = Permohonan::skopProjekOptions();

        return view('permohonan.edit', compact('permohonan', 'kategoriSyarikat', 'tahapTRL', 'kategoriCadangan', 'skopProjek'));
    }

    /**
     * Kemaskini permohonan
     */
    public function update(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('update', $permohonan);

        $submitAction = $request->input('submit_action', 'simpan');

        $kategoriSyarikat = KategoriSyarikat::activeOptions();
        $tahapTRL = TahapTrl::activeOptions();
        $kategoriCadangan = KategoriCadangan::activeOptions();

        $validated = $request->validate([
            'tahun_penubuhan' => 'required|integer|min:1900|max:' . date('Y'),
            'alamat_syarikat' => 'required|string',
            'kategori_syarikat' => ['required', 'string', Rule::in($kategoriSyarikat)],
            'bidang_perniagaan' => 'required|string',
            'ketua_nama' => 'required|string|max:255',
            'ketua_nokp' => 'required|string|max:12',
            'ketua_jawatan' => 'required|string',
            'ketua_emel' => 'required|email',
            'ketua_telefon' => 'required|string',
            'ketua_hp' => 'required|string',
            'tahun_bulan_penglibatan' => 'nullable|required_without_all:tempoh_tahun_penglibatan,tempoh_bulan_penglibatan|regex:/^\d+\/\d+$/',
            'tempoh_tahun_penglibatan' => 'nullable|integer|min:0',
            'tempoh_bulan_penglibatan' => 'nullable|integer|min:0|max:12',
            'pengalaman_teknologi_kuantum' => 'nullable|string',
            'tahun_penglibatan.*' => 'nullable|integer|min:0|max:' . date('Y'),
            'nama_projek.*' => 'nullable|string|max:255',
            'status_projek.*' => 'nullable|in:Aktif,Tidak Aktif,Selesai',
            'tajuk_cadangan' => 'required|string|max:255',
            'tahap_trl' => ['required', 'string', Rule::in(array_keys($tahapTRL))],
            'skop_projek' => 'required|array|min:1',
            'skop_projek.*' => ['required', 'string', Rule::in(Permohonan::skopProjekOptions())],
            'objektif_projek' => 'required|string',
            'hasil_dijangka' => 'required|string',
            'kategori_cadangan' => ['required', 'string', Rule::in($kategoriCadangan)],
            'perlukan_geran' => 'required|boolean',
            'jumlah_geran' => 'nullable|numeric|min:0',
            'sumber_sokongan' => 'nullable|string',
            'keperluan_khas' => 'nullable|string',
            'nama_penandatangan' => 'required|string|max:255',
            'jawatan_penandatangan' => 'required|string',
            'dokumen_profil_syarikat' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_ssm' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_cadangan_penuh' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_garis_masa' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_jadual_perancangan' => 'nullable|file|mimes:pdf|max:5120',
            'tandatangan_digital' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'ahli_nama.*' => 'nullable|string|max:255',
            'ahli_nokp.*' => 'nullable|string|max:12',
            'ahli_jawatan.*' => 'nullable|string',
            'ahli_emel.*' => 'nullable|email',
            'ahli_hp.*' => 'nullable|string',
            'ahli_cv.*' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if (empty($validated['tahun_bulan_penglibatan']) && isset($validated['tempoh_tahun_penglibatan'], $validated['tempoh_bulan_penglibatan'])) {
            $validated['tahun_bulan_penglibatan'] = $validated['tempoh_tahun_penglibatan'] . '/' . $validated['tempoh_bulan_penglibatan'];
        }

        // Ensure uploaded files are stored via Storage::store(), not written directly into DB.
        foreach (self::DOKUMEN_UPLOAD_FIELDS as $dokumenField) {
            unset($validated[$dokumenField]);
        }

        // Parse tahun/bulan format
        [$tahun, $bulan] = explode('/', $validated['tahun_bulan_penglibatan']);

        $validated['nama_syarikat'] = Auth::user()?->company_name;
        $validated['no_pendaftaran_syarikat'] = Auth::user()?->no_ssm;
        $validated['tahun_penglibatan'] = (int)$tahun;
        $validated['bulan_penglibatan'] = (int)$bulan;
        $validated['skop_projek'] = array_values($validated['skop_projek']);

        // Remove the combined field before updating
        unset($validated['tahun_bulan_penglibatan']);
        unset($validated['tempoh_tahun_penglibatan'], $validated['tempoh_bulan_penglibatan']);

        // Collect project data
        $projects = [];
        if ($request->has('nama_projek')) {
            for ($i = 0; $i < count($request->nama_projek); $i++) {
                if (!empty($request->nama_projek[$i])) {
                    $projects[] = [
                        'tahun' => $request->tahun_penglibatan[$i] ?? null,
                        'nama' => $request->nama_projek[$i],
                        'status' => $request->status_projek[$i] ?? null
                    ];
                }
            }
        }

        if (!empty($projects)) {
            $validated['projects_data'] = $projects;
        }

        $permohonan->update($validated);
        $this->syncDokumenUploads($request, $permohonan);

        // Hapus ahli projek lama dan simpan yang baru (preserve existing CV paths)
        $cvFiles = $request->file('ahli_cv') ?? [];
        $cvExistingPaths = $request->input('ahli_cv_existing', []);

        // Get original ahli to check for deleted CVs
        $originalAhlis = $permohonan->ahliProjek;

        // Delete CV files that are being removed
        foreach ($originalAhlis as $index => $ahli) {
            if ($ahli->cv_path && (empty($cvExistingPaths[$index]) || $cvExistingPaths[$index] !== $ahli->cv_path)) {
                Storage::delete($ahli->cv_path);
            }
        }

        $permohonan->ahliProjek()->delete();
        if ($request->has('ahli_nama')) {
            for ($i = 0; $i < count($request->ahli_nama); $i++) {
                if ($request->ahli_nama[$i]) {
                    $cvPath = $cvExistingPaths[$i] ?: null;
                    if (isset($cvFiles[$i]) && $cvFiles[$i] instanceof \Illuminate\Http\UploadedFile && $cvFiles[$i]->isValid()) {
                        // Delete old file if being replaced (already handled above, but keep for safety)
                        if ($cvPath) {
                            Storage::delete($cvPath);
                        }
                        $cvPath = $this->storeUploadedFile($cvFiles[$i], "cv-ahli/{$permohonan->id}");
                    }
                    AhliProjek::create([
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->ahli_nama[$i],
                        'nokp' => $request->ahli_nokp[$i] ?? null,
                        'jawatan' => $request->ahli_jawatan[$i] ?? null,
                        'emel' => $request->ahli_emel[$i] ?? null,
                        'hp' => $request->ahli_hp[$i] ?? null,
                        'cv_path' => $cvPath,
                    ]);
                }
            }
        }

        if ($submitAction === 'hantar' && ($permohonan->status === 'Draf' || $permohonan->is_initial_application_rework)) {
            $oldStatus = $permohonan->status;
            $permohonan->update(['status' => 'Baru']);

            StatusHistory::create([
                'permohonan_id' => $permohonan->id,
                'old_status' => $oldStatus,
                'new_status' => 'Baru',
                'changed_by' => Auth::id(),
                'created_at' => now(),
            ]);

            return redirect()->route('permohonan.show', $permohonan->id)
                ->with('success', in_array($oldStatus, ['Ditolak', 'Ditolak (Pembetulan)'], true)
                    ? 'Permohonan berjaya dihantar semula.'
                    : 'Permohonan berjaya dihantar.');
        }

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', 'Permohonan berjaya dikemaskini.');
    }

    /**
     * Muat turun CV ahli projek
     */
    public function downloadAhliCv(Permohonan $permohonan, AhliProjek $ahli): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorize('view', $permohonan);

        if (!$ahli->cv_path || !Storage::exists($ahli->cv_path)) {
            abort(404, 'CV tidak dijumpai.');
        }

        $filename = 'CV-' . preg_replace('/[^A-Za-z0-9 _\-]/', '', $ahli->nama) . '.pdf';

        return Storage::download($ahli->cv_path, $filename);
    }

    /**
     * Muat turun dokumen sokongan permohonan
     */
    public function downloadDokumen(Permohonan $permohonan, string $field): RedirectResponse|\Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorize('view', $permohonan);

        abort_unless(in_array($field, self::DOKUMEN_UPLOAD_FIELDS, true), 404);

        $path = $permohonan->{$field};
        if (!$path || !Storage::exists($path)) {
            return back()->with('error', 'Dokumen tidak dijumpai atau tidak lagi sah. Sila muat naik semula dokumen tersebut.');
        }

        $label = self::DOKUMEN_LABELS[$field] ?? 'Dokumen';
        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'dat';
        $filename = $label . '-' . $permohonan->id . '.' . $extension;

        return Storage::download($path, $filename);
    }

    /**
     * Preview dokumen sokongan permohonan dalam pelayar.
     */
    public function previewDokumen(Permohonan $permohonan, string $field)
    {
        $this->authorize('view', $permohonan);

        abort_unless(in_array($field, self::DOKUMEN_UPLOAD_FIELDS, true), 404);

        $path = $permohonan->{$field};
        if (!$path || !Storage::exists($path)) {
            return back()->with('error', 'Dokumen tidak dijumpai atau tidak lagi sah. Sila muat naik semula dokumen tersebut.');
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            default => Storage::mimeType($path) ?: 'application/octet-stream',
        };

        $label = self::DOKUMEN_LABELS[$field] ?? 'Dokumen';
        $filename = $label . '-' . $permohonan->id . '.' . ($extension ?: 'dat');

        return response()->file(Storage::path($path), [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Kemukakan permohonan
     */
    public function submit(Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('update', $permohonan);

        // Record status change
        $oldStatus = $permohonan->status;
        $permohonan->update(['status' => 'Baru']);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => $oldStatus,
            'new_status' => 'Baru',
            'changed_by' => Auth::id(),
            'created_at' => now(),
        ]);

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', 'Permohonan berjaya dikemukakan.');
    }

    /**
     * Fasa 2a — Sekretariat mula semakan (Baru → Sedang Diproses)
     */
    public function semak(Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'sekretariat', 403);
        abort_unless($permohonan->status === 'Baru', 422, 'Tindakan tidak sah untuk status semasa.');

        $old = $permohonan->status;
        $permohonan->update(['status' => 'Sedang Diproses']);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => $old,
            'new_status' => 'Sedang Diproses',
            'changed_by' => Auth::id(),
            'notes' => 'Semakan dimulakan oleh Sekretariat.',
            'created_at' => now(),
        ]);

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', 'Semakan permohonan telah dimulakan.');
    }

    /**
     * Fasa 2b — Sekretariat sahkan lengkap (Sedang Diproses → Menunggu Pengesahan)
     */
    public function sahkan(Request $request, Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'sekretariat', 403);
        abort_unless($permohonan->status === 'Sedang Diproses', 422, 'Tindakan tidak sah untuk status semasa.');

        $request->validate(['catatan' => 'nullable|string|max:1000']);

        $old = $permohonan->status;
        $permohonan->update(['status' => 'Menunggu Pengesahan']);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => $old,
            'new_status' => 'Menunggu Pengesahan',
            'changed_by' => Auth::id(),
            'notes' => $request->catatan ?: 'Permohonan disahkan lengkap oleh Sekretariat.',
            'created_at' => now(),
        ]);

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', 'Permohonan disahkan dan dihantar ke Ketua PMO untuk pengesahan.');
    }

    /**
     * Fasa 2 — Sekretariat hantar balik untuk pembetulan
     */
    public function hantarBalik(Request $request, Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'sekretariat', 403);
        abort_unless(in_array($permohonan->status, ['Baru', 'Sedang Diproses']), 422, 'Tindakan tidak sah untuk status semasa.');

        $request->validate(['catatan' => 'required|string|max:1000']);

        $old = $permohonan->status;
        $permohonan->update([
            'status' => 'Ditolak (Pembetulan)',
            'catatan_penolakan' => $request->catatan,
        ]);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => $old,
            'new_status' => 'Ditolak (Pembetulan)',
            'changed_by' => Auth::id(),
            'notes' => $request->catatan,
            'created_at' => now(),
        ]);

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', 'Permohonan telah dihantar balik kepada peserta untuk pembetulan.');
    }

    /**
     * Fasa 3 — Ketua PMO buat keputusan lulus/tolak (Menunggu Pengesahan → Diluluskan / Ditolak)
     */
    public function pengesahan(Request $request, Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'ketua_pmo', 403);
        abort_unless($permohonan->status === 'Menunggu Pengesahan', 422, 'Tindakan tidak sah untuk status semasa.');

        $request->validate([
            'keputusan' => 'required|in:Diluluskan,Ditolak',
            'ulasan'    => 'required_if:keputusan,Ditolak|nullable|string|max:2000',
        ]);

        $old = $permohonan->status;
        $permohonan->update([
            'status'          => $request->keputusan,
            'ulasan_pengarah' => $request->ulasan,
        ]);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status'    => $old,
            'new_status'    => $request->keputusan,
            'changed_by'    => Auth::id(),
            'notes'         => $request->ulasan,
            'created_at'    => now(),
        ]);

        $msg = $request->keputusan === 'Diluluskan'
            ? 'Permohonan telah diluluskan.'
            : 'Permohonan telah ditolak.';

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', $msg);
    }

    /**
     * Sekretariat muat naik surat tawaran penawaran (Diluluskan — sebelum aktif perjanjian)
     */
    public function uploadSuratTawaranPenawaran(Request $request, Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'sekretariat', 403);
        abort_unless($permohonan->status === 'Diluluskan', 422, 'Surat tawaran hanya boleh dimuat naik apabila permohonan diluluskan.');

        $validated = $request->validate([
            'surat_tawaran' => 'required|file|mimes:pdf|max:10240',
        ]);

        /** @var \Illuminate\Http\UploadedFile $file */
        $file = $validated['surat_tawaran'];
        $storedPath = $file->store('surat_tawaran_penawaran/'.$permohonan->id, 'local');

        $permohonan->update([
            'surat_tawaran_penawaran_path' => $storedPath,
            'surat_tawaran_penawaran_nama' => $file->getClientOriginalName(),
            'surat_tawaran_penawaran_uploaded_at' => now(),
        ]);

        return back()->with('success', 'Surat tawaran berjaya dimuat naik. Sila klik "Aktifkan Fasa Perjanjian" untuk meneruskan.');
    }

    /**
     * Sekretariat muat turun surat tawaran penawaran
     */
    public function downloadSuratTawaranPenawaran(Permohonan $permohonan)
    {
        abort_unless(in_array(Auth::user()?->role, ['sekretariat', 'ketua_pmo', 'participant'], true), 403);
        abort_unless(!empty($permohonan->surat_tawaran_penawaran_path), 404, 'Surat tawaran belum dimuat naik.');

        if (!Storage::disk('local')->exists($permohonan->surat_tawaran_penawaran_path)) {
            abort(404, 'Fail surat tawaran tidak ditemui.');
        }

        $downloadName = 'Surat_Tawaran_'.$permohonan->id.'.pdf';

        return response()->download(
            Storage::disk('local')->path($permohonan->surat_tawaran_penawaran_path),
            $downloadName
        );
    }

    /**
     * Sekretariat aktifkan fasa perjanjian (Diluluskan → Menunggu Dokumen Perjanjian)
     */
    public function aktifPerjanjian(Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'sekretariat', 403);
        abort_unless($permohonan->status === 'Diluluskan', 422, 'Tindakan tidak sah untuk status semasa.');
        abort_unless(!empty($permohonan->surat_tawaran_penawaran_path), 422, 'Sila muat naik surat tawaran terlebih dahulu sebelum mengaktifkan fasa perjanjian.');

        $old = $permohonan->status;
        $permohonan->update(['status' => 'Menunggu Dokumen Perjanjian']);

        // Sync the already-uploaded surat tawaran into the perjanjian_documents table
        // so participants can see and download it from the Fasa Perjanjian page.
        $suratTawaranDoc = PerjanjianDocument::firstOrCreate(
            ['permohonan_id' => $permohonan->id, 'document_key' => 'surat_tawaran_mkn'],
            [
                'document_name'     => 'Surat Tawaran',
                'template_filename' => null,
                'required_uploader' => 'secretariat',
            ]
        );

        if (empty($suratTawaranDoc->uploaded_file_path) && !empty($permohonan->surat_tawaran_penawaran_path)) {
            $suratTawaranDoc->update([
                'uploaded_file_path'     => $permohonan->surat_tawaran_penawaran_path,
                'uploaded_original_name' => $permohonan->surat_tawaran_penawaran_nama,
                'uploaded_mime'          => 'application/pdf',
                'uploaded_at'            => $permohonan->surat_tawaran_penawaran_uploaded_at ?? now(),
                'uploaded_by'            => Auth::id(),
                'verification_status'    => 'menunggu',
            ]);
        }

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status'    => $old,
            'new_status'    => 'Menunggu Dokumen Perjanjian',
            'changed_by'    => Auth::id(),
            'notes'         => 'Fasa Perjanjian diaktifkan oleh Sekretariat.',
            'created_at'    => now(),
        ]);

        return redirect()->route('perjanjian.index', $permohonan->id)
            ->with('success', 'Fasa Perjanjian telah diaktifkan.');
    }

    /**
     * Sekretariat aktifkan fasa serahan dokumen (Selesai Perjanjian → Menunggu Dokumen Serahan 50%)
     */
    public function aktifSerahan(Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'sekretariat', 403);
        abort_unless($permohonan->status === 'Selesai Perjanjian', 422, 'Tindakan tidak sah untuk status semasa.');

        $old = $permohonan->status;
        $permohonan->update(['status' => 'Menunggu Dokumen Serahan 50%']);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => $old,
            'new_status' => 'Menunggu Dokumen Serahan 50%',
            'changed_by' => Auth::id(),
            'notes' => 'Fasa Serahan Dokumen diaktifkan oleh Sekretariat.',
            'created_at' => now(),
        ]);

        return redirect()->route('serahan.index', $permohonan->id)
            ->with('success', 'Fasa Serahan Dokumen telah diaktifkan.');
    }

    /**
     * Sekretariat kembalikan status ke fasa sebelumnya.
     */
    public function revert(Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'sekretariat', 403);

        $revertMap = [
            'Sedang Diproses' => [
                'target' => 'Baru',
                'notes' => 'Status dikembalikan ke Baru oleh Sekretariat.',
                'message' => 'Status permohonan berjaya dikembalikan ke Baru.',
            ],
            'Menunggu Pengesahan' => [
                'target' => 'Sedang Diproses',
                'notes' => 'Status dikembalikan ke Sedang Diproses oleh Sekretariat.',
                'message' => 'Status permohonan berjaya dikembalikan ke Semakan.',
            ],
            'Menunggu Dokumen Perjanjian' => [
                'target' => 'Diluluskan',
                'notes' => 'Fasa Perjanjian dibatalkan dan status dikembalikan ke Diluluskan oleh Sekretariat.',
                'message' => 'Fasa Perjanjian berjaya dibatalkan.',
            ],
            'Menunggu Dokumen Serahan 50%' => [
                'target' => 'Selesai Perjanjian',
                'notes' => 'Fasa Serahan Dokumen dibatalkan dan status dikembalikan ke Selesai Perjanjian oleh Sekretariat.',
                'message' => 'Fasa Serahan Dokumen berjaya dibatalkan.',
            ],
        ];

        $transition = $revertMap[$permohonan->status] ?? null;

        abort_unless($transition, 422, 'Tindakan tidak sah untuk status semasa.');

        $old = $permohonan->status;
        $permohonan->update(['status' => $transition['target']]);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => $old,
            'new_status' => $transition['target'],
            'changed_by' => Auth::id(),
            'notes' => $transition['notes'],
            'created_at' => now(),
        ]);

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', $transition['message']);
    }

    /**
     * Padam permohonan
     */
    public function destroy(Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('delete', $permohonan);

        $cvPaths = $permohonan->ahliProjek()
            ->whereNotNull('cv_path')
            ->pluck('cv_path')
            ->filter()
            ->all();

        foreach ($cvPaths as $path) {
            Storage::delete($path);
        }

        foreach (self::DOKUMEN_UPLOAD_FIELDS as $dokumenField) {
            if (!empty($permohonan->{$dokumenField})) {
                Storage::delete($permohonan->{$dokumenField});
            }
        }

        $permohonan->ahliProjek()->delete();
        $permohonan->delete();

        return redirect()->route('permohonan.index')
            ->with('success', 'Permohonan berjaya dipadam.');
    }

    private function syncDokumenUploads(Request $request, Permohonan $permohonan): void
    {
        $updates = [];

        foreach (self::DOKUMEN_UPLOAD_FIELDS as $field) {
            if (!$request->hasFile($field)) {
                continue;
            }

            $uploadedFile = $request->file($field);
            if (!$uploadedFile || !$uploadedFile->isValid()) {
                continue;
            }

            if (!empty($permohonan->{$field})) {
                Storage::delete($permohonan->{$field});
            }

            $updates[$field] = $this->storeUploadedFile($uploadedFile, "permohonan/{$permohonan->id}/dokumen");
        }

        if (!empty($updates)) {
            $permohonan->update($updates);
        }
    }

    private function storeUploadedFile(UploadedFile $uploadedFile, string $directory): string
    {
        $originalName = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = strtolower($uploadedFile->getClientOriginalExtension() ?: $uploadedFile->extension() ?: 'dat');
        $sanitizedName = preg_replace('/[^A-Za-z0-9]+/', '-', (string) $originalName);
        $sanitizedName = trim((string) $sanitizedName, '-');
        $sanitizedName = $sanitizedName !== '' ? $sanitizedName : 'dokumen';
        $filename = $sanitizedName . '-' . now()->format('YmdHis') . '.' . $extension;

        return $uploadedFile->storeAs($directory, $filename);
    }
}
