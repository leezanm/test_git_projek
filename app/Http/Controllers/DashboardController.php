<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        // If user is a participant, show participant dashboard
        if (auth()->user()->role === 'participant') {
            return $this->participantDashboard();
        }

        // Otherwise show admin/general dashboard
        return view('dashboard');
    }

    /**
     * Display participant dashboard with application tracking
     */
    private function participantDashboard(): View
    {
        $application = auth()->user()->permohonan()
            ->with('statusHistories.changedBy')
            ->first();

        return view('dashboard-participant', compact('application'));
    }
}
