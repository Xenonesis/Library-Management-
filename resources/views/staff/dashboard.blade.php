@extends('layout')

@section('title', 'Staff Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Staff Dashboard</h1>
                    <p class="text-muted">Welcome back, {{ $staff->name }}</p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-info me-2">{{ $staff->getRoleDisplayName() }}</span>
                    <small class="text-muted">Last login: {{ $staff->last_login_at?->format('M d, Y H:i') ?? 'Never' }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Books</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_books'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Available Books</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['available_books'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Students</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_students'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Active Loans</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_loans'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-reader fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Activity & Recent Activity -->
    <div class="row mb-4">
        <div class="col-xl-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Today's Activity</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>New Assignments</span>
                        <strong class="text-success">{{ $stats['today_assignments'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Books Returned</span>
                        <strong class="text-info">{{ $stats['today_returns'] }}</strong>
                    </div>
                    <hr>
                    <div class="text-center">
                        <a href="{{ route('staff.daily-report') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-chart-line me-2"></i>
                            View Full Report
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('staff.books') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-book me-2"></i>
                            View Books
                        </a>
                        <a href="{{ route('staff.students') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-users me-2"></i>
                            View Students
                        </a>
                        <a href="{{ route('staff.assignments') }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-list me-2"></i>
                            Current Loans
                        </a>
                        <a href="{{ route('staff.help') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-question-circle me-2"></i>
                            Help & Support
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Library Activity</h6>
                </div>
                <div class="card-body">
                    @if($stats['recent_activity']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Book</th>
                                        <th>Student</th>
                                        <th>Action</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['recent_activity'] as $activity)
                                    <tr>
                                        <td>{{ $activity->created_at->format('M d') }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $activity->book->title ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $activity->book->author ?? 'N/A' }}</small>
                                        </td>
                                        <td>{{ $activity->student->name ?? $activity->student_email }}</td>
                                        <td>
                                            @if($activity->returned_date)
                                                <i class="fas fa-undo text-success me-1"></i> Returned
                                            @else
                                                <i class="fas fa-book text-primary me-1"></i> Borrowed
                                            @endif
                                        </td>
                                        <td>
                                            @if($activity->returned_date)
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($activity->due_date && \Carbon\Carbon::parse($activity->due_date)->isPast())
                                                <span class="badge bg-danger">Overdue</span>
                                            @else
                                                <span class="badge bg-primary">Active</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-4">No recent activity</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Information Cards -->
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">System Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <div class="h4 text-primary">{{ $stats['total_books'] }}</div>
                                <div class="small text-muted">Total Books</div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <div class="h4 text-success">{{ $stats['available_books'] }}</div>
                                <div class="small text-muted">Available</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-info">{{ $stats['total_students'] }}</div>
                                <div class="small text-muted">Students</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-warning">{{ $stats['active_loans'] }}</div>
                                <div class="small text-muted">Active Loans</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Staff Resources</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Access to book catalog and student records
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            View current book assignments and returns
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Generate daily activity reports
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Help and documentation access
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
</style>
@endsection