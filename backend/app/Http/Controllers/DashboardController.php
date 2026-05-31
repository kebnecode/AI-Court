<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\User;
use App\Models\Court;
use App\Models\Document;
use App\Models\Hearing;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Common stats
        $stats = [
            'total_cases' => CaseModel::count(),
            'active_cases' => CaseModel::whereIn('status', ['filed', 'pending', 'in_progress'])->count(),
            'total_documents' => Document::count(),
            'upcoming_hearings' => Hearing::where('date', '>=', now())->where('status', 'scheduled')->count(),
        ];

        // User-specific data
        if ($user->isAdmin()) {
            $stats['total_users'] = User::count();
            $stats['total_courts'] = Court::count();
            $stats['monthly_revenue'] = Payment::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('amount');
            
            $recent_cases = CaseModel::with(['court', 'filedBy'])->latest()->take(10)->get();
            $recent_users = User::latest()->take(5)->get();
        } else {
            $recent_cases = CaseModel::where('filed_by', $user->id)
                ->with(['court'])
                ->latest()
                ->take(10)
                ->get();
        }

        $upcoming_hearings = Hearing::with(['case'])
            ->where('date', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('date')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recent_cases', 'upcoming_hearings'));
    }
}
