@extends('layout')

@section('title', 'Register New Student')

@section('content')
<div class="page-header">
    <h1>👤 Register New Student</h1>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">← Back to Students</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        
        <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required 
                   placeholder="Enter student's full name">
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="student_id">Student ID *</label>
                <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}" required 
                       placeholder="STU001" style="text-transform: uppercase;">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                       placeholder="student@example.com">
            </div>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" 
                   placeholder="(555) 123-4567">
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">👤 Register Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<div class="card" style="background: #e7f3ff; border: 2px dashed #b3d9ff;">
    <h3 style="color: #0056b3; margin-bottom: 1rem;">📋 Student Registration Guidelines</h3>
    <ul style="color: #0056b3; margin-left: 1.5rem;">
        <li>Student ID must be unique and follow your institution's format</li>
        <li>Email address will be used for notifications (when implemented)</li>
        <li>Phone number is optional but recommended for contact purposes</li>
        <li>All registered students can borrow books from the library</li>
    </ul>
</div>
@endsection

@section('scripts')
<script>
    // Auto-uppercase student ID as user types
    document.getElementById('student_id').addEventListener('input', function(e) {
        e.target.value = e.target.value.toUpperCase();
    });
</script>
@endsection