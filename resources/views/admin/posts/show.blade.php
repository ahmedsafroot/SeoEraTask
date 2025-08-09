@extends('admin.layouts.app')

@section('title', 'View Post')
@section('page-title', 'Post Details')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5>{{ $post->title }}</h5>
            <p>{{ $post->contact_mobile_number }}</p>
            <p>{{ $post->description }}</p>
            <p><strong>Author:</strong> {{ $post->user->name }}</p>
            <p><strong>Created At:</strong> {{ $post->created_at->format('d/m/Y h:i A') }}</p>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Back to Posts</a>
        </div>
    </div>
@endsection
