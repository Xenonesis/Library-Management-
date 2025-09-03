@extends('layout')

@section('title', 'Book Returns')

@section('content')
<div class="page-header">
    <h1>📚⬅️ Book Returns</h1>
    <a href="{{ route('assignments.index') }}" class="btn btn-secondary">View All Assignments</a>
</div>

@if($activeAssignments->count() > 0)
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: #333;">📋 Books Currently On Loan</h3>
        
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Student</th>
                        <th>Assigned</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activeAssignments as $assignment)
                    <tr>
                        <td>
                            <strong>{{ $assignment->book->title }}</strong><br>
                            <small style="color: #6c757d;">by {{ $assignment->book->author }}</small><br>
                            <code style="font-size: 0.75rem; color: #6c757d;">{{ $assignment->book->isbn }}</code>
                        </td>
                        <td>
                            <strong>{{ $assignment->student->name }}</strong><br>
                            <small style="color: #6c757d;">{{ $assignment->student->student_id }}</small><br>
                            <small style="color: #6c757d;">{{ $assignment->student->email }}</small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y') }}</td>
                        <td>
                            @php
                                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                                $isOverdue = $dueDate->isPast();
                                $daysLeft = \Carbon\Carbon::now()->diffInDays($dueDate, false);
                            @endphp
                            {{ $dueDate->format('M d, Y') }}
                            <br>
                            @if($isOverdue)
                                <small style="color: #dc3545; font-weight: bold;">
                                    {{ abs($daysLeft) }} days overdue
                                </small>
                            @elseif($daysLeft <= 3)
                                <small style="color: #fd7e14; font-weight: bold;">
                                    {{ $daysLeft }} days left
                                </small>
                            @else
                                <small style="color: #28a745;">
                                    {{ $daysLeft }} days left
                                </small>
                            @endif
                        </td>
                        <td>
                            @if($isOverdue)
                                <span class="badge badge-danger">Overdue</span>
                            @elseif($daysLeft <= 3)
                                <span class="badge badge-warning">Due Soon</span>
                            @else
                                <span class="badge badge-success">Active</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('returns.store') }}" style="display: inline;">
                                @csrf
                                <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
                                <button type="submit" class="btn btn-success btn-sm" 
                                        onclick="return confirm('Mark this book as returned?')">
                                    ✅ Mark Returned
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card" style="background: #f8f9fa;">
        <h4 style="color: #333; margin-bottom: 1rem;">📊 Current Loan Summary</h4>
        @php
            $totalActive = $activeAssignments->count();
            $overdue = $activeAssignments->filter(function($assignment) {
                return \Carbon\Carbon::parse($assignment->due_date)->isPast();
            })->count();
            $dueSoon = $activeAssignments->filter(function($assignment) {
                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                $daysLeft = \Carbon\Carbon::now()->diffInDays($dueDate, false);
                return $daysLeft >= 0 && $daysLeft <= 3;
            })->count();
        @endphp
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; text-align: center;">
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #667eea;">{{ $totalActive }}</div>
                <div style="color: #6c757d;">Total Active Loans</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #dc3545;">{{ $overdue }}</div>
                <div style="color: #6c757d;">Overdue Books</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #fd7e14;">{{ $dueSoon }}</div>
                <div style="color: #6c757d;">Due Within 3 Days</div>
            </div>
        </div>
        
        @if($overdue > 0)
            <div style="margin-top: 1.5rem; padding: 1rem; background-color: #f8d7da; border-radius: 8px; border: 1px solid #f5c6cb;">
                <strong style="color: #721c24;">⚠️ Attention:</strong>
                <span style="color: #721c24;">You have {{ $overdue }} overdue book(s). Please follow up with students to ensure timely returns.</span>
            </div>
        @endif
    </div>
@else
    <div class="card">
        <div class="empty-state">
            <div class="icon">✅</div>
            <h3>No Active Book Loans</h3>
            <p>Great! All books have been returned or no books are currently assigned.</p>
            <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 1rem;">
                <a href="{{ route('assignments.create') }}" class="btn btn-primary">Assign a Book</a>
                <a href="{{ route('assignments.index') }}" class="btn btn-secondary">View All Assignments</a>
            </div>
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
    // Auto-refresh every 30 seconds to keep status current
    setTimeout(function() {
        window.location.reload();
    }, 30000);
</script>
@endsection