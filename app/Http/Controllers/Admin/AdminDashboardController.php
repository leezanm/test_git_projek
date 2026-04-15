<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $userCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $permohonanCounts = [
            'total' => Permohonan::query()->count(),
            'draf' => Permohonan::query()->where('status', 'Draf')->count(),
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

        return view('admin.dashboard', compact('userCounts', 'permohonanCounts', 'latestUsers', 'latestPermohonan'));
    }
}
