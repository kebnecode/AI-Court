<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Court;
use App\Models\CaseModel;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_courts' => Court::count(),
            'total_cases' => CaseModel::count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'monthly_revenue' => Payment::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
        ];

        $recent_users = User::with('court')->latest()->take(10)->get();
        $recent_activities = Activity::with('user')->latest()->take(15)->get();
        $subscription_stats = Subscription::selectRaw('plan_type, COUNT(*) as count')
            ->groupBy('plan_type')
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_activities', 'subscription_stats'));
    }
}
