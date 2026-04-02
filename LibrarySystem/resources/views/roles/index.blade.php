@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Roles & Permissions</h1>
    </div>
</div>

<div class="row">
    @foreach($roles as $roleName => $permissions)
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">{{ ucfirst($roleName) }}</h4>
            </div>
            <div class="card-body">
                <h6>Permissions:</h6>
                <ul>
                    @foreach($permissions as $permission)
                        <li>{{ str_replace('-', ' ', ucfirst($permission)) }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection