@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Available Books</h1>
    </div>
</div>

<div class="row">
    @forelse($books as $book)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $book->title }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">by {{ $book->author }}</h6>
                <p class="card-text"><strong>ISBN:</strong> {{ $book->isbn }}</p>
                <p class="card-text">{{ Str::limit($book->description, 100) }}</p>
                <p class="card-text">
                    <strong>Available Copies:</strong> {{ $book->available_copies }} / {{ $book->total_copies }}
                </p>
                
                @auth
                    @if(auth()->user()->isMember() && $book->available_copies > 0)
                        <form action="{{ route('books.borrow', $book) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">Borrow</button>
                        </form>
                    @elseif(auth()->user()->isMember() && $book->available_copies == 0)
                        <button class="btn btn-secondary" disabled>Not Available</button>
                    @endif
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                        <div class="mt-2">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">No books available.</div>
    </div>
    @endforelse
</div>

@auth
    @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
        <div class="mt-3">
            <a href="{{ route('books.create') }}" class="btn btn-success">Add New Book</a>
        </div>
    @endif
@endauth
@endsection