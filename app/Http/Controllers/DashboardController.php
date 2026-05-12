<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CourtCase;
use App\Models\Hearing;
use App\Models\Task;
use App\Models\Audit;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_cases' => CourtCase::count(),
            'active_cases' => CourtCase::where('status', 'active')->count(),
            'upcoming_hearings' => Hearing::where('hearing_date', '>=', now()->toDateString())->count(),
            'urgent_cases' => CourtCase::where('priority', 'urgent')->count(),
            'pending_tasks' => Task::where('status', 'pending')->count(),
        ];

        $recentCases = CourtCase::with(['judge', 'registrar'])
            ->latest()
            ->take(5)
            ->get();

        $audits = Audit::with('user')->latest()->take(10)->get();

        return view('dashboard', compact('stats', 'recentCases', 'audits'));
    }
}
