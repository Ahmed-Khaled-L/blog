@extends('layouts.app')
@section('title')
    All Posts
@endsection
@section('content')
    <div class="text-center container mt-5">
        <a href="{{ route('posts.create') }}" class="btn btn-success">Create New Post</a>
    </div>

    <div class="container mt-4">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Title</th>
                    <th scope="col">Posted By</th>
                    <th scope="col">Created At</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <th scope="row">{{ $post->id }}</th>
                        <td>{{ $post->title }}</td>
                        <td>
                            {{ $post->user->name }}
                        </td>
                        <td>{{ $post->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary btn-sm me-1">View</a>

                            {{-- Note: Reverting 'id' access to $post->id for consistency/best practice --}}
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-info btn-sm me-1">Edit</a>

                            <form class="d-inline" method="POST" action="{{ route('posts.destroy', $post->id) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete the post titled: \'{{ $post->title }}\'? This action cannot be undone.');">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
