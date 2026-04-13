<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\AhliProjek;
use App\Models\KategoriCadangan;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PermohonanController extends Controller
{
    /**
     * Papar senaraian permohonan
     */
    public function index(): View
    {
        $query = Permohonan::query();

        if (Auth::user()?->role === 'participant') {
            $query->where('user_id', Auth::id());
        }

        $permohonan = $query->latest()->paginate(10);

        return view('permohonan.index', compact('permohonan'));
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

        $kategoriSyarikat = ['Bumiputera', 'GLC', 'Akademik', 'Badan Berkanun', 'Agensi Kerajaan', 'Lain-lain'];
        $tahapTRL = Permohonan::tahapTrlOptions();
        $kategoriCadangan = KategoriCadangan::query()
            ->where('aktif', true)
            ->orderBy('susunan')
            ->pluck('nama')
            ->all();
        $skopProjek = ['Keselamatan Data', 'Komunikasi Selamat', 'Kriptografi', 'Lain-lain'];

        return view('permohonan.create', compact('kategoriSyarikat', 'tahapTRL', 'kategoriCadangan', 'skopProjek'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Permohonan::class);

        $kategoriCadangan = KategoriCadangan::query()
            ->where('aktif', true)
            ->pluck('nama')
            ->all();

        $validated = $request->validate([
            'tahun_penubuhan' => 'required|integer|min:1900|max:' . date('Y'),
            'alamat_syarikat' => 'required|string',
            'kategori_syarikat' => 'required|in:Bumiputera,GLC,Akademik,Badan Berkanun,Agensi Kerajaan,Lain-lain',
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
            'tahap_trl' => 'required|in:' . implode(',', array_keys(Permohonan::tahapTrlOptions())),
            'skop_projek' => 'required|in:Keselamatan Data,Komunikasi Selamat,Kriptografi,Lain-lain',
            'objektif_projek' => 'required|string',
            'hasil_dijangka' => 'required|string',
            'kategori_cadangan' => ['required', 'string', Rule::in($kategoriCadangan)],
            'perlukan_geran' => 'required|boolean',
            'jumlah_geran' => 'nullable|numeric|min:0',
            'sumber_sokongan' => 'nullable|string',
            'keperluan_khas' => 'nullable|string',
            'nama_penandatangan' => 'required|string|max:255',
            'jawatan_penandatangan' => 'required|string',
            'ahli_nama.*' => 'nullable|string|max:255',
            'ahli_nokp.*' => 'nullable|string|max:12',
            'ahli_jawatan.*' => 'nullable|string',
            'ahli_emel.*' => 'nullable|email',
            'ahli_hp.*' => 'nullable|string',
        ]);

        if (empty($validated['tahun_bulan_penglibatan']) && isset($validated['tempoh_tahun_penglibatan'], $validated['tempoh_bulan_penglibatan'])) {
            $validated['tahun_bulan_penglibatan'] = $validated['tempoh_tahun_penglibatan'] . '/' . $validated['tempoh_bulan_penglibatan'];
        }

        // Parse tahun/bulan format
        [$tahun, $bulan] = explode('/', $validated['tahun_bulan_penglibatan']);

        $validated['user_id'] = Auth::id();
        $validated['nama_syarikat'] = Auth::user()?->company_name;
        $validated['no_pendaftaran_syarikat'] = Auth::user()?->no_ssm;
        $validated['status'] = 'Draf';
        $validated['tahun_penglibatan'] = (int)$tahun;
        $validated['bulan_penglibatan'] = (int)$bulan;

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
            $validated['projects_data'] = json_encode($projects);
        }

        $permohonan = Permohonan::create($validated);

        // Record initial status history
        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status' => null,
            'new_status' => 'Draf',
            'changed_by' => Auth::id(),
            'created_at' => now(),
        ]);

        // Simpan ahli projek
        if ($request->has('ahli_nama')) {
            for ($i = 0; $i < count($request->ahli_nama); $i++) {
                if ($request->ahli_nama[$i]) {
                    AhliProjek::create([
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->ahli_nama[$i],
                        'nokp' => $request->ahli_nokp[$i] ?? null,
                        'jawatan' => $request->ahli_jawatan[$i] ?? null,
                        'emel' => $request->ahli_emel[$i] ?? null,
                        'hp' => $request->ahli_hp[$i] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', 'Permohonan berjaya disimpan.');
    }

    /**
     * Papar permohonan
     */
    public function show(Permohonan $permohonan): View
    {
        $this->authorize('view', $permohonan);

        return view('permohonan.show', compact('permohonan'));
    }

    /**
     * Papar borang edit permohonan
     */
    public function edit(Permohonan $permohonan): View
    {
        $this->authorize('update', $permohonan);

        $kategoriSyarikat = ['Bumiputera', 'GLC', 'Akademik', 'Badan Berkanun', 'Agensi Kerajaan', 'Lain-lain'];
        $tahapTRL = Permohonan::tahapTrlOptions();
        $kategoriCadangan = KategoriCadangan::query()
            ->where('aktif', true)
            ->orderBy('susunan')
            ->pluck('nama')
            ->all();
        $skopProjek = ['Keselamatan Data', 'Komunikasi Selamat', 'Kriptografi', 'Lain-lain'];

        return view('permohonan.edit', compact('permohonan', 'kategoriSyarikat', 'tahapTRL', 'kategoriCadangan', 'skopProjek'));
    }

    /**
     * Kemaskini permohonan
     */
    public function update(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $this->authorize('update', $permohonan);

        $kategoriCadangan = KategoriCadangan::query()
            ->where('aktif', true)
            ->pluck('nama')
            ->all();

        $validated = $request->validate([
            'tahun_penubuhan' => 'required|integer|min:1900|max:' . date('Y'),
            'alamat_syarikat' => 'required|string',
            'kategori_syarikat' => 'required|in:Bumiputera,GLC,Akademik,Badan Berkanun,Agensi Kerajaan,Lain-lain',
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
            'tahap_trl' => 'required|in:' . implode(',', array_keys(Permohonan::tahapTrlOptions())),
            'skop_projek' => 'required|in:Keselamatan Data,Komunikasi Selamat,Kriptografi,Lain-lain',
            'objektif_projek' => 'required|string',
            'hasil_dijangka' => 'required|string',
            'kategori_cadangan' => ['required', 'string', Rule::in($kategoriCadangan)],
            'perlukan_geran' => 'required|boolean',
            'jumlah_geran' => 'nullable|numeric|min:0',
            'sumber_sokongan' => 'nullable|string',
            'keperluan_khas' => 'nullable|string',
            'nama_penandatangan' => 'required|string|max:255',
            'jawatan_penandatangan' => 'required|string',
            'ahli_nama.*' => 'nullable|string|max:255',
            'ahli_nokp.*' => 'nullable|string|max:12',
            'ahli_jawatan.*' => 'nullable|string',
            'ahli_emel.*' => 'nullable|email',
            'ahli_hp.*' => 'nullable|string',
        ]);

        if (empty($validated['tahun_bulan_penglibatan']) && isset($validated['tempoh_tahun_penglibatan'], $validated['tempoh_bulan_penglibatan'])) {
            $validated['tahun_bulan_penglibatan'] = $validated['tempoh_tahun_penglibatan'] . '/' . $validated['tempoh_bulan_penglibatan'];
        }

        // Parse tahun/bulan format
        [$tahun, $bulan] = explode('/', $validated['tahun_bulan_penglibatan']);

        $validated['nama_syarikat'] = Auth::user()?->company_name;
        $validated['no_pendaftaran_syarikat'] = Auth::user()?->no_ssm;
        $validated['tahun_penglibatan'] = (int)$tahun;
        $validated['bulan_penglibatan'] = (int)$bulan;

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
            $validated['projects_data'] = json_encode($projects);
        }

        // Record status change if status is being updated
        if (isset($validated['status']) && $validated['status'] !== $permohonan->status) {
            StatusHistory::create([
                'permohonan_id' => $permohonan->id,
                'old_status' => $permohonan->status,
                'new_status' => $validated['status'],
                'changed_by' => Auth::id(),
                'created_at' => now(),
            ]);
        }

        $permohonan->update($validated);

        // Hapus ahli projek lama dan simpan yang baru
        $permohonan->ahliProjek()->delete();
        if ($request->has('ahli_nama')) {
            for ($i = 0; $i < count($request->ahli_nama); $i++) {
                if ($request->ahli_nama[$i]) {
                    AhliProjek::create([
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->ahli_nama[$i],
                        'nokp' => $request->ahli_nokp[$i] ?? null,
                        'jawatan' => $request->ahli_jawatan[$i] ?? null,
                        'emel' => $request->ahli_emel[$i] ?? null,
                        'hp' => $request->ahli_hp[$i] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('permohonan.show', $permohonan->id)
            ->with('success', 'Permohonan berjaya dikemaskini.');
    }

    /**
     * Papar status permohonan
     */
    public function status(Permohonan $permohonan): View
    {
        $this->authorize('view', $permohonan);

        return view('permohonan.status', compact('permohonan'));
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
     * Sekretariat aktifkan modul perjanjian (Diluluskan → Menunggu Dokumen Perjanjian)
     */
    public function aktifPerjanjian(Permohonan $permohonan): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'sekretariat', 403);
        abort_unless($permohonan->status === 'Diluluskan', 422, 'Tindakan tidak sah untuk status semasa.');

        $old = $permohonan->status;
        $permohonan->update(['status' => 'Menunggu Dokumen Perjanjian']);

        StatusHistory::create([
            'permohonan_id' => $permohonan->id,
            'old_status'    => $old,
            'new_status'    => 'Menunggu Dokumen Perjanjian',
            'changed_by'    => Auth::id(),
            'notes'         => 'Modul Perjanjian diaktifkan oleh Sekretariat.',
            'created_at'    => now(),
        ]);

        return redirect()->route('perjanjian.index', $permohonan->id)
            ->with('success', 'Modul Perjanjian telah diaktifkan.');
    }
}
