@extends('layout')

@section('title', 'Librarian Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Librarian Dashboard</h1>
                    <p class="text-muted">Welcome back, {{ $librarian->name }}</p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary me-2">{{ $librarian->getRoleDisplayName() }}</span>
                    <small class="text-muted">Last login: {{ $librarian->last_login_at?->format('M d, Y H:i') ?? 'Never' }}</small>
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

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Overdue Books</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['overdue_books'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Stats -->
    <div class="row mb-4">
        <div class="col-xl-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Book Assignments</h6>
                </div>
                <div class="card-body">
                    @if($stats['recent_assignments']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Book</th>
                                        <th>Student</th>
                                        <th>Date Assigned</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['recent_assignments'] as $assignment)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $assignment->book->title ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $assignment->book->author ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <div>{{ $assignment->student->name ?? $assignment->student_email }}</div>
                                        </td>
                                        <td>{{ $assignment->created_at->format('M d, Y') }}</td>
                                        <td>{{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') : 'N/A' }}</td>
                                        <td>
                                            @if($assignment->returned_date)
                                                <span class="badge bg-success">Returned</span>
                                            @elseif($assignment->due_date && \Carbon\Carbon::parse($assignment->due_date)->isPast())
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
                        <p class="text-muted text-center">No recent assignments</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Today's Activity</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Books Returned Today</span>
                        <strong>{{ $stats['today_returns'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Students</span>
                        <strong>{{ $stats['total_students'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Books Borrowed</span>
                        <strong>{{ $stats['borrowed_books'] }}</strong>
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
                        <a href="{{ route('librarian.books') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-book me-2"></i>
                            Manage Books
                        </a>
                        <a href="{{ route('librarian.assignments') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-plus me-2"></i>
                            New Assignment
                        </a>
                        <a href="{{ route('librarian.returns') }}" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-undo me-2"></i>
                            Process Returns
                        </a>
                        <a href="{{ route('librarian.overdue') }}" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Overdue Books
                        </a>
                    </div>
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
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}
</style>
@endsection