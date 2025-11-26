@extends('layout')

@section('title', 'Students Management')

@section('content')
<div class="page-header">
    <h1>🎓 Students Management</h1>
    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Register New Student</a>
</div>

@if($students->count() > 0)
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registered Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td><strong>{{ $student->name }}</strong></td>
                    <td><code>{{ $student->student_id }}</code></td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone ?: 'N/A' }}</td>
                    <td>{{ $student->created_at->format('M d, Y') }}</td>
                    <td>
                        @php
                            $activeBooks = \App\Models\BookAssignment::where('student_id', $student->id)->whereNull('returned_date')->count();
                        @endphp
                        @if($activeBooks > 0)
                            <span class="badge badge-warning">{{ $activeBooks }} book(s) borrowed</span>
                        @else
                            <span class="badge badge-success">Available</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="card">
        <div class="empty-state">
            <div class="icon">🎓</div>
            <h3>No Students Registered</h3>
            <p>Start by registering your first student to enable book lending!</p>
            <a href="{{ route('students.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Register First Student</a>
        </div>
    </div>
@endif

<!-- Floating Action Button -->
<a href="{{ route('students.create') }}" class="fab" title="Register New Student">
    🎓
</a>
@endsection