@extends('admin.layouts.app')

@section('title', 'View User')
@section('page-title', 'User Details')

@section('content')
<div class="card">
    <div class="card-body">
        <h5>{{ $user->name }}</h5>
        <p><strong>Username:</strong> {{ $user->username }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Mobile Number:</strong> {{ $user->mobile_number }}</p>
        <p><strong>Created At:</strong> {{ $user->created_at->format('d/m/Y h:i A') }}</p>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back to Users</a>
    </div>
</div>
@endsection
