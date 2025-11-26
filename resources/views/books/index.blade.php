@extends('layout')

@section('title', 'Books Management')

@section('content')
<div class="page-header">
    <h1>📚 Books Management</h1>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Add New Book</a>
</div>

@if($books->count() > 0)
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Year</th>
                    <th>Available Copies</th>
                    <th>Added Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td><strong>{{ $book->title }}</strong></td>
                    <td>{{ $book->author }}</td>
                    <td><code>{{ $book->isbn }}</code></td>
                    <td>{{ $book->published_year }}</td>
                    <td>
                        <span class="badge {{ $book->available_copies > 0 ? 'badge-success' : 'badge-danger' }}">
                            {{ $book->available_copies }} copies
                        </span>
                    </td>
                    <td>{{ $book->created_at->format('M d, Y') }}</td>
                    <td class="actions">
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('books.destroy', $book->id) }}" style="display: inline;" 
                              onsubmit="return confirm('Are you sure you want to delete this book?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="card">
        <div class="empty-state">
            <div class="icon">📚</div>
            <h3>No Books Yet</h3>
            <p>Start building your library by adding your first book!</p>
            <a href="{{ route('books.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Add First Book</a>
        </div>
    </div>
@endif

<!-- Floating Action Button -->
<a href="{{ route('books.create') }}" class="fab" title="Add New Book">
    📚
</a>
@endsection