@extends('layout')

@section('title', 'Assign Book to Student')

@section('content')
<div class="page-header">
    <h1>📚➡️👤 Assign Book to Student</h1>
    <a href="{{ route('assignments.index') }}" class="btn btn-secondary">← Back to Assignments</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('assignments.store') }}">
        @csrf
        
        <div class="form-group">
            <label for="book_id">Select Book *</label>
            <select id="book_id" name="book_id" required>
                <option value="">Choose a book to assign...</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                        {{ $book->title }} by {{ $book->author }} 
                        ({{ $book->available_copies }} copies available)
                    </option>
                @endforeach
            </select>
            @if($books->count() == 0)
                <small style="color: #dc3545;">No books with available copies. <a href="{{ route('books.create') }}">Add books</a> first.</small>
            @endif
        </div>
        
        <div class="form-group">
            <label for="student_id">Select Student *</label>
            <select id="student_id" name="student_id" required>
                <option value="">Choose a student...</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->name }} ({{ $student->student_id }})
                    </option>
                @endforeach
            </select>
            @if($students->count() == 0)
                <small style="color: #dc3545;">No students registered. <a href="{{ route('students.create') }}">Register students</a> first.</small>
            @endif
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="assigned_date">Assignment Date *</label>
                <input type="date" id="assigned_date" name="assigned_date" 
                       value="{{ old('assigned_date', date('Y-m-d')) }}" required>
            </div>
            
            <div class="form-group">
                <label for="due_date">Due Date *</label>
                <input type="date" id="due_date" name="due_date" 
                       value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" required>
            </div>
        </div>
        
        @if($books->count() > 0 && $students->count() > 0)
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">📋 Assign Book</button>
                <a href="{{ route('assignments.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        @endif
    </form>
</div>

@if($books->count() > 0 && $students->count() > 0)
    <div class="card" style="background: #e8f5e8; border: 2px dashed #c3e6c3;">
        <h3 style="color: #2d5a2d; margin-bottom: 1rem;">✅ Assignment Guidelines</h3>
        <ul style="color: #2d5a2d; margin-left: 1.5rem;">
            <li>Only books with available copies can be assigned</li>
            <li>Students cannot have the same book assigned multiple times</li>
            <li>Default lending period is 14 days (you can adjust the due date)</li>
            <li>The system automatically tracks available copies</li>
        </ul>
    </div>
@endif

@if($books->count() == 0 || $students->count() == 0)
    <div class="card" style="background: #fff3cd; border: 2px solid #ffeaa7;">
        <h4 style="color: #856404; margin-bottom: 1rem;">⚠️ Setup Required</h4>
        <p style="color: #856404; margin-bottom: 1rem;">Before you can assign books, you need:</p>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            @if($books->count() == 0)
                <a href="{{ route('books.create') }}" class="btn btn-secondary">Add Books</a>
            @endif
            @if($students->count() == 0)
                <a href="{{ route('students.create') }}" class="btn btn-secondary">Register Students</a>
            @endif
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
    // Auto-set minimum due date to assigned date + 1 day
    document.getElementById('assigned_date').addEventListener('change', function(e) {
        const assignedDate = new Date(e.target.value);
        const minDueDate = new Date(assignedDate);
        minDueDate.setDate(minDueDate.getDate() + 1);
        
        const dueDateInput = document.getElementById('due_date');
        dueDateInput.min = minDueDate.toISOString().split('T')[0];
        
        // If due date is before the new minimum, update it
        if (new Date(dueDateInput.value) <= assignedDate) {
            const defaultDueDate = new Date(assignedDate);
            defaultDueDate.setDate(defaultDueDate.getDate() + 14); // 14 days default
            dueDateInput.value = defaultDueDate.toISOString().split('T')[0];
        }
    });
    
    // Set initial minimum due date
    document.getElementById('assigned_date').dispatchEvent(new Event('change'));
</script>
@endsection