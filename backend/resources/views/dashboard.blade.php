@extends('layouts.court')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-white">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('cases.create') }}" class="btn btn-gold">
                <i class="fas fa-plus"></i> File New Case
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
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
                        <div class="stat-value">{{ $stats['active_cases'] }}</div>
                        <div class="stat-label">Active Cases</div>
                    </div>
                    <i class="fas fa-folder-open"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $stats['total_documents'] }}</div>
                        <div class="stat-label">Documents</div>
                    </div>
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $stats['upcoming_hearings'] }}</div>
                        <div class="stat-label">Upcoming Hearings</div>
                    </div>
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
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
                        <div class="stat-value">₦{{ number_format($stats['monthly_revenue'], 2) }}</div>
                        <div class="stat-label">Monthly Revenue</div>
                    </div>
                    <i class="fas fa-naira-sign"></i>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="row">
        <!-- Recent Cases -->
        <div class="col-lg-8 mb-4">
            <div class="table-container">
                <h4 class="mb-3">
                    <i class="fas fa-list"></i> Recent Cases
                </h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Case Number</th>
                                <th>Title</th>
                                <th>Court</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_cases as $case)
                            <tr>
                                <td><strong>{{ $case->case_number }}</strong></td>
                                <td>{{ Str::limit($case->title, 40) }}</td>
                                <td>{{ $case->court->name }}</td>
                                <td>
                                    <span class="badge-status bg-{{ $case->status === 'closed' ? 'secondary' : ($case->status === 'in_progress' ? 'primary' : 'warning') }}">
                                        {{ ucfirst(str_replace('_', ' ', $case->status)) }}
                                    </span>
                                </td>
                                <td>{{ $case->filing_date->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('cases.show', $case) }}" class="btn btn-sm btn-court">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No cases found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Upcoming Hearings -->
        <div class="col-lg-4 mb-4">
            <div class="table-container">
                <h4 class="mb-3">
                    <i class="fas fa-calendar"></i> Upcoming Hearings
                </h4>
                @forelse($upcoming_hearings as $hearing)
                <div class="mb-3 p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid var(--secondary-color);">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong>{{ $hearing->case->case_number }}</strong>
                            <div class="text-muted small">{{ $hearing->case->title }}</div>
                        </div>
                        <span class="badge bg-primary">{{ $hearing->status }}</span>
                    </div>
                    <div class="mt-2">
                        <i class="fas fa-calendar-day"></i> {{ $hearing->date->format('M d, Y') }}
                        <i class="fas fa-clock ms-2"></i> {{ $hearing->time }}
                    </div>
                    <div class="small text-muted mt-1">
                        <i class="fas fa-map-marker-alt"></i> {{ $hearing->location }}
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                    <p>No upcoming hearings</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
