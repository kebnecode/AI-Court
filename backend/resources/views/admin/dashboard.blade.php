@extends('layouts.court')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-white">
            <i class="fas fa-cog"></i> Admin Dashboard
        </h1>
        <div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-gold">
                <i class="fas fa-user-plus"></i> Add User
            </a>
        </div>
    </div>

    <!-- Admin Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $stats['total_users'] }}</div>
                        <div class="stat-label">Total Users</div>
                    </div>
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $stats['total_courts'] }}</div>
                        <div class="stat-label">Courts</div>
                    </div>
                    <i class="fas fa-landmark"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $stats['total_cases'] }}</div>
                        <div class="stat-label">Total Cases</div>
                    </div>
                    <i class="fas fa-briefcase"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">₦{{ number_format($stats['monthly_revenue'], 2) }}</div>
                        <div class="stat-label">Monthly Revenue</div>
                    </div>
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Users -->
        <div class="col-lg-6 mb-4">
            <div class="table-container">
                <h4 class="mb-3">
                    <i class="fas fa-users"></i> Recent Users
                </h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-{{ 
                                        $user->role === 'admin' ? 'danger' : 
                                        ($user->role === 'judge' ? 'primary' : 
                                        ($user->role === 'lawyer' ? 'success' : 'secondary')) 
                                    }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No users found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-court btn-sm">
                    View All Users <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Subscription Stats -->
        <div class="col-lg-6 mb-4">
            <div class="table-container">
                <h4 class="mb-3">
                    <i class="fas fa-crown"></i> Subscriptions
                </h4>
                <div class="row">
                    @foreach($subscription_stats as $stat)
                    <div class="col-6 mb-3">
                        <div class="p-3" style="background: #f8f9fa; border-radius: 10px; text-align: center;">
                            <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);">
                                {{ $stat->count }}
                            </div>
                            <div class="text-muted">{{ ucfirst($stat->plan_type) }} Plan</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-court btn-sm">
                    Manage Subscriptions <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-12">
            <div class="table-container">
                <h4 class="mb-3">
                    <i class="fas fa-history"></i> Recent Activities
                </h4>
                <div class="list-group">
                    @forelse($recent_activities as $activity)
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">
                                <i class="fas fa-user-circle"></i> 
                                <strong>{{ $activity->user->name }}</strong>
                            </h6>
                            <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1">{{ $activity->description }}</p>
                        <small class="text-muted">
                            <i class="fas fa-tag"></i> {{ str_replace('_', ' ', ucfirst($activity->action)) }}
                        </small>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        No recent activities
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
