<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriCadangan;
use App\Models\KategoriSyarikat;
use App\Models\TahapTrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class SystemManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.system-management.index', [
            'tahapTrl' => TahapTrl::query()->orderBy('susunan')->orderBy('kod')->get(),
            'kategoriCadangan' => KategoriCadangan::query()->orderBy('susunan')->orderBy('nama')->get(),
            'kategoriSyarikat' => KategoriSyarikat::query()->orderBy('susunan')->orderBy('nama')->get(),
        ]);
    }

    public function storeTahapTrl(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('tahapTrl', [
            'tahap_trl_kod' => ['required', 'string', 'max:50', Rule::unique('tahap_trl', 'kod')],
            'tahap_trl_nama' => ['required', 'string', 'max:255'],
            'tahap_trl_susunan' => ['nullable', 'integer', 'min:0'],
        ]);

        TahapTrl::create([
            'kod' => strtoupper(trim($validated['tahap_trl_kod'])),
            'nama' => trim($validated['tahap_trl_nama']),
            'susunan' => $validated['tahap_trl_susunan'] ?? 0,
            'aktif' => $request->boolean('tahap_trl_aktif', true),
        ]);

        return $this->redirectToSection('tahap-trl', 'Tahap TRL berjaya ditambah.');
    }

    public function destroyTahapTrl(TahapTrl $tahapTrl): RedirectResponse
    {
        return $this->deleteLookupRecord(
            section: 'tahap-trl',
            label: 'Tahap TRL ' . $tahapTrl->kod,
            action: fn () => $tahapTrl->delete(),
        );
    }

    public function storeKategoriCadangan(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('kategoriCadangan', [
            'kategori_cadangan_nama' => ['required', 'string', 'max:255', Rule::unique('kategori_cadangan', 'nama')],
            'kategori_cadangan_susunan' => ['nullable', 'integer', 'min:0'],
        ]);

        KategoriCadangan::create([
            'nama' => trim($validated['kategori_cadangan_nama']),
            'susunan' => $validated['kategori_cadangan_susunan'] ?? 0,
            'aktif' => $request->boolean('kategori_cadangan_aktif', true),
        ]);

        return $this->redirectToSection('kategori-cadangan', 'Kategori cadangan berjaya ditambah.');
    }

    public function destroyKategoriCadangan(KategoriCadangan $kategoriCadangan): RedirectResponse
    {
        return $this->deleteLookupRecord(
            section: 'kategori-cadangan',
            label: 'Kategori cadangan ' . $kategoriCadangan->nama,
            action: fn () => $kategoriCadangan->delete(),
        );
    }

    public function storeKategoriSyarikat(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('kategoriSyarikat', [
            'kategori_syarikat_nama' => ['required', 'string', 'max:255', Rule::unique('kategori_syarikat', 'nama')],
            'kategori_syarikat_susunan' => ['nullable', 'integer', 'min:0'],
        ]);

        KategoriSyarikat::create([
            'nama' => trim($validated['kategori_syarikat_nama']),
            'susunan' => $validated['kategori_syarikat_susunan'] ?? 0,
            'aktif' => $request->boolean('kategori_syarikat_aktif', true),
        ]);

        return $this->redirectToSection('kategori-syarikat', 'Kategori syarikat berjaya ditambah.');
    }

    public function destroyKategoriSyarikat(KategoriSyarikat $kategoriSyarikat): RedirectResponse
    {
        return $this->deleteLookupRecord(
            section: 'kategori-syarikat',
            label: 'Kategori syarikat ' . $kategoriSyarikat->nama,
            action: fn () => $kategoriSyarikat->delete(),
        );
    }

    private function redirectToSection(string $section, string $message, string $status = 'success'): RedirectResponse
    {
        return redirect()->to(route('admin.system-management.index') . '#' . $section)
            ->with($status, $message);
    }

    private function deleteLookupRecord(string $section, string $label, callable $action): RedirectResponse
    {
        try {
            $action();
        } catch (Throwable $e) {
            Log::error('Admin gagal padam data pengurusan sistem.', [
                'section' => $section,
                'label' => $label,
                'error' => $e->getMessage(),
            ]);

            return $this->redirectToSection($section, $label . ' tidak berjaya dipadam.', 'error');
        }

        return $this->redirectToSection($section, $label . ' berjaya dipadam.');
    }
}
