@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Dashboard</h4>
            </div>
            <div class="card-body">
                <h4>Welcome, {{ auth()->user()->name }}!</h4>
                <p>Your role: <strong>{{ ucfirst(auth()->user()->role) }}</strong></p>
                
                {{-- Member Dashboard --}}
                @if(auth()->user()->isMember())
                    <div class="alert alert-info">
                        <p>You can borrow up to <strong>{{ auth()->user()->borrow_limit }}</strong> books.</p>
                        <p>Currently borrowed: <strong>{{ auth()->user()->borrowed_count }}</strong> books</p>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('books.index') }}" class="btn btn-primary">Browse Books</a>
                        <a href="{{ route('my-books') }}" class="btn btn-info">My Books</a>
                        <a href="{{ route('profile') }}" class="btn btn-secondary">My Profile</a>
                    </div>
                
                {{-- Librarian Dashboard --}}
                @elseif(auth()->user()->isLibrarian())
                    <div class="alert alert-success">
                        <p>You have librarian privileges.</p>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('books.index') }}" class="btn btn-primary">Manage Books</a>
                        <a href="{{ route('members.index') }}" class="btn btn-warning">View Members</a>
                        <a href="{{ route('books.create') }}" class="btn btn-success">Add New Book</a>
                        <a href="{{ route('profile') }}" class="btn btn-secondary">My Profile</a>
                    </div>
                
                {{-- Admin Dashboard --}}
                @elseif(auth()->user()->isAdmin())
                    <div class="alert alert-danger">
                        <p>You have full administrator privileges.</p>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('books.index') }}" class="btn btn-primary">Manage Books</a>
                        <a href="{{ route('members.index') }}" class="btn btn-warning">View Members</a>
                        <a href="{{ route('books.create') }}" class="btn btn-success">Add New Book</a>
                        <a href="{{ route('create-librarian') }}" class="btn btn-info">Add Librarian</a>
                        <a href="{{ route('roles.index') }}" class="btn btn-dark">Roles & Permissions</a>
                        <a href="{{ route('profile') }}" class="btn btn-secondary">My Profile</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection