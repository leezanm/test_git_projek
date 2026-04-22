<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $permohonanRows = Permohonan::query()
            ->select(['id', 'tajuk_cadangan', 'nama_syarikat', 'kategori_syarikat', 'status', 'updated_at'])
            ->orderByLatestActivity()
            ->get();

        $userRows = User::query()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->latest('created_at')
            ->get();

        $dashboardUsers = User::query()
            ->select(['id', 'name', 'email', 'role', 'company_name', 'created_at'])
            ->latest('created_at')
            ->get();

        $userCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $roleMap = [
            'admin' => 'Admin',
            'sekretariat' => 'Sekretariat',
            'ketua_pmo' => 'Ketua PMO',
            'pengarah' => 'Pengarah',
            'panel_penilai' => 'Panel Penilai',
            'participant' => 'Peserta',
        ];

        $permohonanCounts = [
            'total' => Permohonan::query()->count(),
            'dalam_semakan' => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses', 'Semakan', 'Semakan Perjanjian', 'Semakan Serahan 50%', 'Semakan Serahan 100%'])->count(),
            'lulus' => Permohonan::query()->whereIn('status', ['Diluluskan', 'Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
            'gagal' => Permohonan::query()->whereIn('status', ['Ditolak', 'Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'])->count(),
        ];

        $latestUsers = User::query()
            ->latest()
            ->limit(10)
            ->get();

        $latestPermohonan = Permohonan::query()
            ->with('user')
            ->latest()
            ->limit(10)
            ->get();

        $agencyOrder = ['Bumiputera', 'GLC', 'Akademik', 'Badan Berkanun', 'Agensi Kerajaan', 'Lain-lain'];
        $agencyCounts = Permohonan::query()
            ->selectRaw('kategori_syarikat, COUNT(*) as total')
            ->groupBy('kategori_syarikat')
            ->pluck('total', 'kategori_syarikat')
            ->toArray();

        $agencyLabels = [];
        $agencyData = [];

        foreach ($agencyOrder as $agencyType) {
            $agencyLabels[] = $agencyType;
            $agencyData[] = $agencyCounts[$agencyType] ?? 0;
        }

        $agencyDetails = [];
        foreach ($agencyOrder as $agencyType) {
            $agencyDetails[$agencyType] = $this->formatPermohonanRows(
                $permohonanRows->filter(fn (Permohonan $permohonan) => $permohonan->kategori_syarikat === $agencyType)
            );
        }

        $pipeline = [
            'Semakan' => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses', 'Semakan', 'Semakan Perjanjian', 'Semakan Serahan 50%', 'Semakan Serahan 100%'])->count(),
            'Lulus' => Permohonan::query()->whereIn('status', ['Diluluskan', 'Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
            'Gagal' => Permohonan::query()->whereIn('status', ['Ditolak', 'Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'])->count(),
        ];

        $pipelineStatusMap = [
            'Semakan' => ['Baru', 'Sedang Diproses', 'Semakan', 'Semakan Perjanjian', 'Semakan Serahan 50%', 'Semakan Serahan 100%'],
            'Lulus' => ['Diluluskan', 'Selesai Perjanjian', 'Selesai Serahan Dokumen'],
            'Gagal' => ['Ditolak', 'Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'],
        ];

        $pipelineDetails = [];
        foreach ($pipelineStatusMap as $stageLabel => $statuses) {
            $pipelineDetails[$stageLabel] = $this->formatPermohonanRows(
                $permohonanRows->filter(fn (Permohonan $permohonan) => in_array($permohonan->status, $statuses, true))
            );
        }

        $donutDetails = [];
        foreach ($roleMap as $roleKey => $roleLabel) {
            $donutDetails[$roleLabel] = $this->formatUserRows(
                $userRows->filter(fn (User $user) => $user->role === $roleKey)
            );
        }

        return view('admin.dashboard', compact('userCounts', 'permohonanCounts', 'latestUsers', 'latestPermohonan', 'agencyLabels', 'agencyData', 'pipeline', 'donutDetails', 'agencyDetails', 'pipelineDetails', 'dashboardUsers'));
    }

    private function formatPermohonanRows(Collection $rows): array
    {
        return $rows
            ->map(fn (Permohonan $permohonan) => [
                'id' => $permohonan->id,
                'tajuk_cadangan' => $permohonan->tajuk_cadangan ?: '-',
                'nama_syarikat' => $permohonan->nama_syarikat ?: '-',
                'kategori_syarikat' => $permohonan->kategori_syarikat ?: '-',
                'status' => $permohonan->status ?: '-',
                'updated_at' => $permohonan->updated_at?->format('d/m/Y H:i') ?? '-',
            ])
            ->values()
            ->all();
    }

    private function formatUserRows(Collection $rows): array
    {
        return $rows
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name ?: '-',
                'email' => $user->email ?: '-',
                'role_label' => $user->role_label ?: '-',
                'created_at' => $user->created_at?->format('d/m/Y H:i') ?? '-',
            ])
            ->values()
            ->all();
    }
}
