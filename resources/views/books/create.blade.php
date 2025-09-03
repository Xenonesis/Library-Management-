@extends('layout')

@section('title', 'Add New Book')

@section('content')
<div class="page-header">
    <h1>📖 Add New Book</h1>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">← Back to Books</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        
        <div class="form-row">
            <div class="form-group">
                <label for="title">Book Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required 
                       placeholder="Enter book title">
            </div>
            
            <div class="form-group">
                <label for="author">Author *</label>
                <input type="text" id="author" name="author" value="{{ old('author') }}" required 
                       placeholder="Enter author name">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="isbn">ISBN *</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" required 
                       placeholder="978-0-123456-78-9">
            </div>
            
            <div class="form-group">
                <label for="published_year">Published Year *</label>
                <input type="number" id="published_year" name="published_year" 
                       value="{{ old('published_year') }}" required 
                       min="1000" max="{{ date('Y') }}" 
                       placeholder="{{ date('Y') }}">
            </div>
        </div>
        
        <div class="form-group">
            <label for="available_copies">Available Copies *</label>
            <input type="number" id="available_copies" name="available_copies" 
                   value="{{ old('available_copies', 1) }}" required 
                   min="0" max="999" 
                   placeholder="Number of copies available">
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">💾 Save Book</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<div class="card" style="background: #f8f9fa; border: 2px dashed #dee2e6;">
    <h3 style="color: #6c757d; margin-bottom: 1rem;">💡 Tips for Adding Books</h3>
    <ul style="color: #6c757d; margin-left: 1.5rem;">
        <li>Make sure the ISBN is unique and correctly formatted</li>
        <li>Use the full title of the book including subtitles</li>
        <li>Include the author's first and last name</li>
        <li>Set the correct number of available copies for lending</li>
    </ul>
</div>
@endsection