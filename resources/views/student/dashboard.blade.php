@extends('layout')

@section('title', 'Student Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Student Portal</h1>
                    <p class="text-muted">Welcome, {{ $student->name }}</p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-success me-2">{{ $student->getRoleDisplayName() }}</span>
                    <small class="text-muted">Last login: {{ $student->last_login_at?->format('M d, Y H:i') ?? 'Never' }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Available Books</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['available_books'] }}</div>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">My Borrowed Books</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['my_borrowed_books'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-reader fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Overdue Books</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['my_overdue_books'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Reading History</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['my_reading_history'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-history fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Popular Books</h6>
                </div>
                <div class="card-body">
                    @if($stats['popular_books']->count() > 0)
                        <div class="row">
                            @foreach($stats['popular_books'] as $book)
                            <div class="col-md-6 mb-3">
                                <div class="card border-left-info">
                                    <div class="card-body py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="fw-bold">{{ $book->title }}</div>
                                                <div class="text-muted small">{{ $book->author }}</div>
                                                <div class="text-success small">Available: {{ $book->available_copies }}</div>
                                            </div>
                                            <div class="text-end">
                                                <div class="badge bg-info">{{ $book->borrow_count ?? 0 }} borrows</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center">No popular books data available</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('student.books') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>
                            Browse Books
                        </a>
                        <a href="{{ route('student.my-books') }}" class="btn btn-success">
                            <i class="fas fa-book-reader me-2"></i>
                            My Borrowed Books
                        </a>
                        <a href="{{ route('student.history') }}" class="btn btn-info">
                            <i class="fas fa-history me-2"></i>
                            Reading History
                        </a>
                        <a href="{{ route('student.search') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-search me-2"></i>
                            Advanced Search
                        </a>
                    </div>
                </div>
            </div>

            <!-- Library Stats -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Library Overview</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Books in Library</span>
                        <strong>{{ $stats['total_books'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Books I Can Borrow</span>
                        <strong>{{ $stats['available_books'] }}</strong>
                    </div>
                    @if($stats['my_overdue_books'] > 0)
                    <div class="alert alert-warning py-2 px-3 mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        You have <strong>{{ $stats['my_overdue_books'] }}</strong> overdue book(s). 
                        Please return them as soon as possible.
                    </div>
                    @else
                    <div class="alert alert-success py-2 px-3 mb-0">
                        <i class="fas fa-check-circle me-2"></i>
                        All your books are up to date!
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('student.search') }}" method="GET" class="d-flex">
                        <input type="text" name="q" class="form-control me-2" placeholder="Search for books by title, author, or ISBN..." value="{{ request('q') }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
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