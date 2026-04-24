<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View|RedirectResponse
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        abort_unless($user, 403);

        if ($user->isParticipant()) {
            return $this->participantDashboard();
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return $this->staffDashboard();
    }

    /**
     * Display participant dashboard with application tracking
     */
    private function participantDashboard(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $application = $user->permohonan()
            ->with('statusHistories.changedBy')
            ->first();

        return view('dashboard-participant', compact('application'));
    }

    private function staffDashboard(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return match ($user->role) {
            'sekretariat' => $this->sekretariatDashboard(),
            'ketua_pmo' => $this->ketuaPmoDashboard(),
            'pengarah' => $this->pengarahDashboard(),
            'panel_penilai' => $this->panelPenilaiDashboard(),
            default => $this->genericStaffDashboard(),
        };
    }

    private function sekretariatDashboard(): View
    {
        $permohonanRows = Permohonan::query()
            ->select(['id', 'tajuk_cadangan', 'nama_syarikat', 'kategori_syarikat', 'status', 'updated_at'])
            ->orderByLatestActivity()
            ->get();

        $statusGroups = [
            'Draf Peserta' => ['Draf'],
            'Permohonan Baru' => ['Baru'],
            'Sedang Diproses' => ['Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'],
            'Dokumen Perjanjian' => ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Selesai Perjanjian'],
            'Fasa Serahan' => ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Selesai Serahan Dokumen'],
            'Perlu Pembetulan' => ['Ditolak', 'Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'],
        ];

        $pipelineStatusMap = [
            'Draf' => ['Draf'],
            'Baru' => ['Baru'],
            'Diproses' => ['Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'],
            'Perjanjian' => ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'],
            'Serahan' => ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'],
            'Pembetulan' => ['Ditolak', 'Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'],
        ];

        $stats = [
            'baru'              => Permohonan::query()->where('status', 'Baru')->count(),
            'diproses'          => Permohonan::query()->where('status', 'Sedang Diproses')->count(),
            'perjanjian'        => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Menunggu Dokumen Serahan 100%'])->count(),
            'pembetulan'        => Permohonan::query()->whereIn('status', ['Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'])->count(),
            'menunggu_tawaran'  => Permohonan::query()->whereIn('status', ['Diluluskan', 'Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'])->count(),
            'semakan_perjanjian'=> Permohonan::query()->where('status', 'Semakan Perjanjian')->count(),
            'semakan_serahan'   => Permohonan::query()->whereIn('status', ['Semakan Serahan 50%', 'Semakan Serahan 100%'])->count(),
        ];

        $statusBreakdown = Permohonan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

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
            'Draf' => Permohonan::query()->where('status', 'Draf')->count(),
            'Baru' => Permohonan::query()->where('status', 'Baru')->count(),
            'Diproses' => Permohonan::query()->whereIn('status', ['Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'])->count(),
            'Perjanjian' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'])->count(),
            'Serahan' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'])->count(),
            'Pembetulan' => Permohonan::query()->whereIn('status', ['Ditolak', 'Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'])->count(),
        ];

        $donutDetails = [];
        foreach ($statusGroups as $groupLabel => $statuses) {
            $donutDetails[$groupLabel] = $this->formatPermohonanRows(
                $permohonanRows->filter(fn (Permohonan $permohonan) => in_array($permohonan->status, $statuses, true))
            );
        }

        $pipelineDetails = [];
        foreach ($pipelineStatusMap as $stageLabel => $statuses) {
            $pipelineDetails[$stageLabel] = $this->formatPermohonanRows(
                $permohonanRows->filter(fn (Permohonan $permohonan) => in_array($permohonan->status, $statuses, true))
            );
        }

        return view('dashboard-sekretariat', compact('stats', 'statusBreakdown', 'agencyLabels', 'agencyData', 'pipeline', 'donutDetails', 'agencyDetails', 'pipelineDetails'));
    }

    private function ketuaPmoDashboard(): View
    {
        $pendingKetuaApprovalQuery = Permohonan::query()->where(function ($query) {
            $query->where('status', 'Menunggu Pengesahan')
                ->orWhere('status', 'Menunggu Surat Tawaran MKN')
                ->orWhere(function ($serahan50) {
                    $serahan50->where('status', 'Semakan Serahan 50%')
                        ->whereNotNull('serahan_50_sekretariat_submitted_at');
                })
                ->orWhere(function ($serahan100) {
                    $serahan100->where('status', 'Semakan Serahan 100%')
                        ->whereNotNull('serahan_100_sekretariat_submitted_at');
                });
        });

        $pendingSerahanApprovalQuery = Permohonan::query()->where(function ($query) {
            $query->where(function ($serahan50) {
                $serahan50->where('status', 'Semakan Serahan 50%')
                    ->whereNotNull('serahan_50_sekretariat_submitted_at');
            })->orWhere(function ($serahan100) {
                $serahan100->where('status', 'Semakan Serahan 100%')
                    ->whereNotNull('serahan_100_sekretariat_submitted_at');
            });
        });

        $permohonanRows = Permohonan::query()
            ->select(['id', 'tajuk_cadangan', 'nama_syarikat', 'kategori_syarikat', 'status', 'updated_at'])
            ->orderByLatestActivity()
            ->get();

        $statusGroups = [
            'Draf Peserta' => ['Draf'],
            'Menunggu Keputusan' => ['Menunggu Pengesahan', 'Menunggu Surat Tawaran MKN', 'Semakan Serahan 50%', 'Semakan Serahan 100%'],
            'Surat Tawaran' => ['Menunggu Surat Tawaran'],
            'Fasa Perjanjian' => ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'],
            'Fasa Serahan' => ['Menunggu Dokumen Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'],
            'Selesai' => ['Selesai Perjanjian', 'Selesai Serahan Dokumen'],
        ];

        $pipelineStatusMap = [
            'Draf' => ['Draf'],
            'Keputusan PMO' => ['Menunggu Pengesahan', 'Menunggu Surat Tawaran MKN', 'Semakan Serahan 50%', 'Semakan Serahan 100%'],
            'Surat Tawaran' => ['Menunggu Surat Tawaran'],
            'Perjanjian' => ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'],
            'Serahan' => ['Menunggu Dokumen Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'],
            'Selesai' => ['Selesai Perjanjian', 'Selesai Serahan Dokumen'],
        ];

        $stats = [
			'untuk_disahkan' => (clone $pendingKetuaApprovalQuery)->count(),
			'permohonan_kelulusan' => Permohonan::query()->where('status', 'Menunggu Pengesahan')->count(),
            'perjanjian_kelulusan' => Permohonan::query()->where('status', 'Menunggu Surat Tawaran MKN')->count(),
			'serahan_kelulusan' => (clone $pendingSerahanApprovalQuery)->count(),
            'menunggu_surat' => Permohonan::query()->whereIn('status', ['Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'])->count(),
            'selesai' => Permohonan::query()->whereIn('status', ['Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
        ];

        $statusBreakdown = Permohonan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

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
            'Draf' => Permohonan::query()->where('status', 'Draf')->count(),
			'Keputusan PMO' => (clone $pendingKetuaApprovalQuery)->count(),
            'Surat Tawaran' => Permohonan::query()->where('status', 'Menunggu Surat Tawaran')->count(),
            'Perjanjian' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'])->count(),
            'Serahan' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'])->count(),
            'Selesai' => Permohonan::query()->whereIn('status', ['Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
        ];

        $donutDetails = [];
        foreach ($statusGroups as $groupLabel => $statuses) {
            $donutDetails[$groupLabel] = $this->formatPermohonanRows(
                $permohonanRows->filter(fn (Permohonan $permohonan) => in_array($permohonan->status, $statuses, true))
            );
        }

        $pipelineDetails = [];
        foreach ($pipelineStatusMap as $stageLabel => $statuses) {
            $pipelineDetails[$stageLabel] = $this->formatPermohonanRows(
                $permohonanRows->filter(fn (Permohonan $permohonan) => in_array($permohonan->status, $statuses, true))
            );
        }

        $pendingPerjanjianApprovals = Permohonan::query()
            ->select(['id', 'tajuk_cadangan', 'nama_syarikat', 'updated_at'])
            ->where('status', 'Menunggu Surat Tawaran MKN')
            ->orderByLatestActivity()
            ->limit(8)
            ->get();

		$pendingSerahanApprovals = (clone $pendingSerahanApprovalQuery)
			->select(['id', 'tajuk_cadangan', 'nama_syarikat', 'status', 'updated_at'])
			->orderByLatestActivity()
			->limit(8)
			->get();

		return view('dashboard-ketua-pmo', compact('stats', 'statusBreakdown', 'agencyLabels', 'agencyData', 'pipeline', 'donutDetails', 'agencyDetails', 'pipelineDetails', 'pendingPerjanjianApprovals', 'pendingSerahanApprovals'));
    }

    private function pengarahDashboard(): View
    {
        $permohonanRows = Permohonan::query()
            ->select(['id', 'tajuk_cadangan', 'nama_syarikat', 'kategori_syarikat', 'status', 'updated_at'])
            ->orderByLatestActivity()
            ->get();

        $statusGroups = [
            'Draf Peserta' => ['Draf'],
            'Dalam Semakan' => ['Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'],
            'Diluluskan' => ['Diluluskan'],
            'Fasa Perjanjian' => ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'],
            'Fasa Serahan' => ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'],
            'Ditolak' => ['Ditolak'],
        ];

        $pipelineStatusMap = [
            'Draf' => ['Draf'],
            'Permohonan' => ['Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'],
            'Diluluskan' => ['Diluluskan'],
            'Perjanjian' => ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'],
            'Serahan 50%' => ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)'],
            'Serahan 100%' => ['Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'],
        ];

        $stats = [
            'jumlah'      => Permohonan::query()->count(),
            'aktif'       => Permohonan::query()->whereIn('status', ['Draf', 'Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan', 'Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN', 'Semakan Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)'])->count(),
            'diluluskan'  => Permohonan::query()->where('status', 'Diluluskan')->count(),
            'selesai'     => Permohonan::query()->whereIn('status', ['Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
        ];

        // Chart: status distribution donut
        $statusBreakdown = Permohonan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Chart: agency distribution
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

        // Chart: pipeline funnel
        $pipeline = [
            'Draf'         => Permohonan::query()->where('status', 'Draf')->count(),
            'Permohonan'   => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'])->count(),
            'Diluluskan'   => Permohonan::query()->where('status', 'Diluluskan')->count(),
            'Perjanjian'   => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'])->count(),
            'Serahan 50%'  => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)'])->count(),
            'Serahan 100%' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'])->count(),
        ];

        $donutDetails = [];
        foreach ($statusGroups as $groupLabel => $statuses) {
            $donutDetails[$groupLabel] = $this->formatPermohonanRows(
                $permohonanRows->filter(fn (Permohonan $permohonan) => in_array($permohonan->status, $statuses, true))
            );
        }

        $pipelineDetails = [];
        foreach ($pipelineStatusMap as $stageLabel => $statuses) {
            $pipelineDetails[$stageLabel] = $this->formatPermohonanRows(
                $permohonanRows->filter(fn (Permohonan $permohonan) => in_array($permohonan->status, $statuses, true))
            );
        }

        return view('dashboard-pengarah', compact('stats', 'statusBreakdown', 'agencyLabels', 'agencyData', 'pipeline', 'donutDetails', 'agencyDetails', 'pipelineDetails'));
    }

    private function panelPenilaiDashboard(): View
    {
        $stats = [
            'untuk_dinilai' => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses'])->count(),
            'semakan_perjanjian' => Permohonan::query()->whereIn('status', ['Semakan Perjanjian', 'Semakan Serahan 50%', 'Semakan Serahan 100%'])->count(),
            'selesai' => Permohonan::query()->whereIn('status', ['Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
        ];

        $latestPermohonan = $this->latestPermohonan();

        return view('dashboard-panel-penilai', compact('stats', 'latestPermohonan'));
    }

    private function genericStaffDashboard(): View
    {
        $stats = [
            'total' => Permohonan::query()->count(),
            'processing' => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses', 'Semakan Perjanjian', 'Semakan Serahan 50%', 'Semakan Serahan 100%'])->count(),
            'completed' => Permohonan::query()->whereIn('status', ['Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
        ];

        $latestPermohonan = $this->latestPermohonan();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $roleLabel = $user->role_label;

        $roleTheme = [
            'header' => 'from-sky-700 to-blue-800',
            'subText' => 'text-sky-100',
            'mutedText' => 'text-sky-200',
            'accentText' => 'text-sky-600',
            'accentHover' => 'hover:text-sky-700',
        ];

        return view('dashboard-staff', compact('stats', 'latestPermohonan', 'roleLabel', 'roleTheme'));
    }

    private function latestPermohonan()
    {
        return Permohonan::query()
            ->orderByLatestActivity()
            ->limit(10)
            ->get();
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
}
