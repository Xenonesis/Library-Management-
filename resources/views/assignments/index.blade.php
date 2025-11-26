@extends('layout')

@section('title', 'Book Assignments')

@section('content')
<div class="page-header">
    <h1>📋 Book Assignments</h1>
    <a href="{{ route('assignments.create') }}" class="btn btn-primary">+ Assign Book</a>
</div>

@if($assignments->count() > 0)
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Student</th>
                    <th>Assigned Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Days</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assignments as $assignment)
                <tr>
                    <td>
                        <strong>{{ $assignment->book->title }}</strong><br>
                        <small style="color: #6c757d;">by {{ $assignment->book->author }}</small>
                    </td>
                    <td>
                        <strong>{{ $assignment->student->name }}</strong><br>
                        <small style="color: #6c757d;">{{ $assignment->student->student_id }}</small>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}</td>
                    <td>
                        @if($assignment->returned_date)
                            <span class="badge badge-success">
                                Returned {{ \Carbon\Carbon::parse($assignment->returned_date)->format('M d') }}
                            </span>
                        @else
                            @php
                                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                                $isOverdue = $dueDate->isPast();
                            @endphp
                            @if($isOverdue)
                                <span class="badge badge-danger">Overdue</span>
                            @else
                                <span class="badge badge-warning">Active</span>
                            @endif
                        @endif
                    </td>
                    <td>
                        @if($assignment->returned_date)
                            @php
                                $assignedDate = \Carbon\Carbon::parse($assignment->assigned_date);
                                $returnedDate = \Carbon\Carbon::parse($assignment->returned_date);
                                $daysHeld = $assignedDate->diffInDays($returnedDate);
                            @endphp
                            <small style="color: #28a745;">{{ $daysHeld }} days held</small>
                        @else
                            @php
                                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                                $today = \Carbon\Carbon::now();
                                $daysLeft = $today->diffInDays($dueDate, false);
                            @endphp
                            @if($daysLeft < 0)
                                <small style="color: #dc3545; font-weight: bold;">{{ abs($daysLeft) }} days overdue</small>
                            @elseif($daysLeft <= 3)
                                <small style="color: #fd7e14; font-weight: bold;">{{ $daysLeft }} days left</small>
                            @else
                                <small style="color: #6c757d;">{{ $daysLeft }} days left</small>
                            @endif
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="card" style="background: #f8f9fa;">
        <h4 style="color: #333; margin-bottom: 1rem;">📊 Assignment Statistics</h4>
        @php
            $activeAssignments = $assignments->whereNull('returned_date')->count();
            $completedAssignments = $assignments->whereNotNull('returned_date')->count();
            $overdueAssignments = $assignments->whereNull('returned_date')->filter(function($assignment) {
                return \Carbon\Carbon::parse($assignment->due_date)->isPast();
            })->count();
        @endphp
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; text-align: center;">
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #ffc107;">{{ $activeAssignments }}</div>
                <div style="color: #6c757d;">Active Assignments</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #28a745;">{{ $completedAssignments }}</div>
                <div style="color: #6c757d;">Completed Returns</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #dc3545;">{{ $overdueAssignments }}</div>
                <div style="color: #6c757d;">Overdue Books</div>
            </div>
        </div>
    </div>
@else
    <div class="card">
        <div class="empty-state">
            <div class="icon">📋</div>
            <h3>No Book Assignments Yet</h3>
            <p>Start lending books to students by creating your first assignment!</p>
            <a href="{{ route('assignments.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Create First Assignment</a>
        </div>
    </div>
@endif

<!-- Floating Action Button -->
<a href="{{ route('assignments.create') }}" class="fab" title="Assign Book">
    📋
</a>
@endsection