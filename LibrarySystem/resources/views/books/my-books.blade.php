@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">My Borrowed Books</h1>
    </div>
</div>

<div class="row">
    @forelse($borrowings as $borrowing)
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $borrowing->book->title }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">by {{ $borrowing->book->author }}</h6>
                <p class="card-text">{{ Str::limit($borrowing->book->description, 100) }}</p>
                <p class="card-text"><small>Borrowed on: {{ $borrowing->borrowed_at->format('Y-m-d') }}</small></p>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">You haven't borrowed any books.</div>
    </div>
    @endforelse
</div>
@endsection