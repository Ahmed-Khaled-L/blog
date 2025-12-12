@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0">✏️ Edit Blog Post</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('posts.update', $post->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="title" class="form-label fw-bold">Post Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" required
                                    placeholder="Enter a catchy title" value="{{ old('title', $post->title) }}">
                                @error('title')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="user_id" class="form-label fw-bold">Posted By (Author) <span
                                        class="text-danger">*</span></label>

                                <select class="form-select" id="user_id" name="user_id" required>
                                    <option value="" disabled>Select an author...</option>

                                    @foreach ($users as $user)
                                        <option @selected($user->id == $post->user_id) value="{{ $user->id }}">{{ $user->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('user_id')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="content" class="form-label fw-bold">Post Content <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="content" name="content" rows="10" required
                                    placeholder="Write your amazing post content here...">{{ old('content', $post->content) }}</textarea>
                                @error('content')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            <div class="d-flex justify-content-end">
                                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-warning text-dark">
                                    <i class="bi bi-arrow-repeat"></i> Update Post
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
