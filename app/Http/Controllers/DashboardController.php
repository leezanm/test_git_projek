<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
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
        $stats = [
            'baru'              => Permohonan::query()->where('status', 'Baru')->count(),
            'diproses'          => Permohonan::query()->where('status', 'Sedang Diproses')->count(),
            'perjanjian'        => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Menunggu Dokumen Serahan 100%'])->count(),
            'pembetulan'        => Permohonan::query()->whereIn('status', ['Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'])->count(),
            'menunggu_tawaran'  => Permohonan::query()->where('status', 'Diluluskan')->count(),
        ];

        $statusBreakdown = Permohonan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $monthlyTrend = Permohonan::query()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->orderByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->pluck('total', 'month')
            ->toArray();

        $trendLabels = [];
        $trendData = [];
        for ($i = 11; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $trendLabels[] = now()->subMonths($i)->format('M Y');
            $trendData[] = $monthlyTrend[$key] ?? 0;
        }
        $latestPermohonan = Permohonan::query()
            ->whereIn('status', ['Baru', 'Sedang Diproses', 'Diluluskan', 'Menunggu Dokumen Perjanjian', 'Ditolak (Pembetulan)', 'Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)'])
            ->latest()
            ->limit(10)
            ->get();

        $pipeline = [
            'Baru' => Permohonan::query()->where('status', 'Baru')->count(),
            'Diproses' => Permohonan::query()->whereIn('status', ['Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'])->count(),
            'Perjanjian' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'])->count(),
            'Serahan' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'])->count(),
            'Pembetulan' => Permohonan::query()->whereIn('status', ['Ditolak', 'Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'])->count(),
        ];

        return view('dashboard-sekretariat', compact('stats', 'statusBreakdown', 'trendLabels', 'trendData', 'latestPermohonan', 'pipeline'));
    }

    private function ketuaPmoDashboard(): View
    {
        $stats = [
            'untuk_disahkan' => Permohonan::query()->whereIn('status', ['Menunggu Pengesahan', 'Menunggu Surat Tawaran MKN', 'Semakan Serahan 50%', 'Semakan Serahan 100%'])->count(),
            'menunggu_surat' => Permohonan::query()->whereIn('status', ['Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'])->count(),
            'selesai' => Permohonan::query()->whereIn('status', ['Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
        ];

        $statusBreakdown = Permohonan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $monthlyTrend = Permohonan::query()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->orderByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->pluck('total', 'month')
            ->toArray();

        $trendLabels = [];
        $trendData = [];
        for ($i = 11; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $trendLabels[] = now()->subMonths($i)->format('M Y');
            $trendData[] = $monthlyTrend[$key] ?? 0;
        }

        $pipeline = [
            'Keputusan PMO' => Permohonan::query()->whereIn('status', ['Menunggu Pengesahan', 'Menunggu Surat Tawaran MKN', 'Semakan Serahan 50%', 'Semakan Serahan 100%'])->count(),
            'Surat Tawaran' => Permohonan::query()->where('status', 'Menunggu Surat Tawaran')->count(),
            'Perjanjian' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'])->count(),
            'Serahan' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'])->count(),
            'Selesai' => Permohonan::query()->whereIn('status', ['Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
        ];

        return view('dashboard-ketua-pmo', compact('stats', 'statusBreakdown', 'trendLabels', 'trendData', 'pipeline'));
    }

    private function pengarahDashboard(): View
    {
        $stats = [
            'jumlah'      => Permohonan::query()->count(),
            'aktif'       => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan', 'Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN', 'Semakan Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)'])->count(),
            'diluluskan'  => Permohonan::query()->where('status', 'Diluluskan')->count(),
            'selesai'     => Permohonan::query()->whereIn('status', ['Selesai Perjanjian', 'Selesai Serahan Dokumen'])->count(),
        ];

        // Chart: status distribution donut
        $statusBreakdown = Permohonan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Chart: monthly submission trend (last 12 months)
        $monthlyTrend = Permohonan::query()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->orderByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->pluck('total', 'month')
            ->toArray();

        // Fill missing months with 0
        $trendLabels = [];
        $trendData = [];
        for ($i = 11; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $label = now()->subMonths($i)->translatedFormat('M Y');
            $trendLabels[] = now()->subMonths($i)->format('M Y');
            $trendData[] = $monthlyTrend[$key] ?? 0;
        }

        // Chart: pipeline funnel
        $pipeline = [
            'Permohonan'   => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'])->count(),
            'Diluluskan'   => Permohonan::query()->where('status', 'Diluluskan')->count(),
            'Perjanjian'   => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'])->count(),
            'Serahan 50%'  => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)'])->count(),
            'Serahan 100%' => Permohonan::query()->whereIn('status', ['Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'])->count(),
        ];

        return view('dashboard-pengarah', compact('stats', 'statusBreakdown', 'trendLabels', 'trendData', 'pipeline'));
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
            ->latest()
            ->limit(10)
            ->get();
    }
}
