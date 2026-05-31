@extends('layouts.court')

@section('title', 'Cases')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-white">
            <i class="fas fa-briefcase"></i> Case Management
        </h1>
        <a href="{{ route('cases.create') }}" class="btn btn-gold">
            <i class="fas fa-plus"></i> File New Case
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="table-container mb-4">
        <form method="GET" action="{{ route('cases.index') }}" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search cases..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="filed" {{ request('status') === 'filed' ? 'selected' : '' }}>Filed</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                    <option value="appealed" {{ request('status') === 'appealed' ? 'selected' : '' }}>Appealed</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-court w-100">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </div>

    <!-- Cases Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Case Number</th>
                        <th>Title</th>
                        <th>Court</th>
                        <th>Judge</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Filing Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $case)
                    <tr>
                        <td><strong>{{ $case->case_number }}</strong></td>
                        <td>{{ Str::limit($case->title, 50) }}</td>
                        <td>{{ $case->court->name }}</td>
                        <td>{{ $case->judge ? $case->judge->name : 'Unassigned' }}</td>
                        <td>
                            <span class="badge-status bg-{{ 
                                $case->status === 'closed' ? 'secondary' : 
                                ($case->status === 'in_progress' ? 'primary' : 
                                ($case->status === 'filed' ? 'info' : 'warning')) 
                            }}">
                                {{ ucfirst(str_replace('_', ' ', $case->status)) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ 
                                $case->priority === 'urgent' ? 'danger' : 
                                ($case->priority === 'high' ? 'warning' : 
                                ($case->priority === 'medium' ? 'info' : 'secondary')) 
                            }}">
                                {{ ucfirst($case->priority) }}
                            </span>
                        </td>
                        <td>{{ $case->filing_date->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('cases.show', $case) }}" class="btn btn-sm btn-court" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('cases.edit', $case) }}" class="btn btn-sm btn-gold" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="fas fa-folder-open fa-3x mb-3"></i>
                            <p>No cases found. File your first case!</p>
                            <a href="{{ route('cases.create') }}" class="btn btn-gold">
                                <i class="fas fa-plus"></i> File New Case
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $cases->links() }}
        </div>
    </div>
</div>
@endsection
