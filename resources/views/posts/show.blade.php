@extends('layouts.app')
@section('title')
    Post Details
@endsection
@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Post Details</h4>
                    </div>
                    <div class="card-body">
                        <h1 class="card-title text-primary mb-3">{{ $post->title }}</h1>

                        <p class="card-subtitle text-muted mb-4">
                            Posted By: <strong>{{ $post->user->name }}</strong> | Created At: {{ $post->created_at }}
                        </p>

                        <hr>

                        <p class="card-text fs-5">
                            {{ $post->content }}
                        </p>
                        <p class="card-text">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Vitae, sint repellendus veritatis
                            nisi mollitia facere, consectetur dignissimos cupiditate atque corrupti dolore dicta
                            sapiente, laudantium placeat doloribus earum quibusdam impedit totam!
                        </p>
                    </div>

                    <div class="card-footer text-end">
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary me-2">Back to All Posts</a>
                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning me-2">Edit Post</a>

                        <form class="d-inline" method="POST" action="{{ route('posts.destroy', $post->id) }}"
                            onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Post</button>
                        </form>
                    </div>
                </div>
                <div class="card shadow-sm mb-5">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">👤 Post Creator Information</h5>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-3">{{ $post->user->name }}</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <span class="fw-bold me-2">Username:</span>
                                {{ $post->user->name }}
                            </li>
                            <li class="list-group-item">
                                <span class="fw-bold me-2">Email Address:</span>
                                <a href="mailto:{{ $post->user->email }}">{{ $post->user->email }}</a>
                            </li>
                            <li class="list-group-item">
                                <span class="fw-bold me-2">Joined Site:</span>
                                {{ $post->user->created_at->format('F d, Y') }}
                                ({{ $post->user->created_at->diffForHumans() }})
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
