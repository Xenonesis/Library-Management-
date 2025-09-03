@extends('layout')

@section('title', 'Edit Book')

@section('content')
<div class="page-header">
    <h1>✏️ Edit Book</h1>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">← Back to Books</a>
</div>

<div class="card">
    <h3 style="margin-bottom: 1.5rem; color: #333;">Editing: {{ $book->title }}</h3>
    
    <form method="POST" action="{{ route('books.update', $book->id) }}">
        @csrf
        @method('PUT')
        
        <div class="form-row">
            <div class="form-group">
                <label for="title">Book Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required 
                       placeholder="Enter book title">
            </div>
            
            <div class="form-group">
                <label for="author">Author *</label>
                <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required 
                       placeholder="Enter author name">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="isbn">ISBN *</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required 
                       placeholder="978-0-123456-78-9">
            </div>
            
            <div class="form-group">
                <label for="published_year">Published Year *</label>
                <input type="number" id="published_year" name="published_year" 
                       value="{{ old('published_year', $book->published_year) }}" required 
                       min="1000" max="{{ date('Y') }}" 
                       placeholder="{{ date('Y') }}">
            </div>
        </div>
        
        <div class="form-group">
            <label for="available_copies">Available Copies *</label>
            <input type="number" id="available_copies" name="available_copies" 
                   value="{{ old('available_copies', $book->available_copies) }}" required 
                   min="0" max="999" 
                   placeholder="Number of copies available">
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">💾 Update Book</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<div class="card" style="background: #fff3cd; border: 2px solid #ffeaa7;">
    <h4 style="color: #856404; margin-bottom: 1rem;">⚠️ Important Notes</h4>
    <ul style="color: #856404; margin-left: 1.5rem; margin-bottom: 0;">
        <li>This book was added on {{ $book->created_at->format('M d, Y \a\t g:i A') }}</li>
        <li>Changing the available copies affects the lending system</li>
        <li>Make sure the ISBN remains unique across all books</li>
    </ul>
</div>
@endsection