@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-success text-white">
                        <h3 class="mb-0">✍️ Create New Blog Post</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('posts.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label fw-bold">Post Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" required
                                    placeholder="Enter a catchy title" value="{{ old('title') }}">
                                @error('title')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="user_id" class="form-label fw-bold">Posted By (Author) <span
                                        class="text-danger">*</span></label>

                                <select class="form-select" id="user_id" name="user_id" required>
                                    <option value="" disabled selected>Select an author...</option>

                                    @foreach ($users as $user)
                                        <option value="{{ $user['id'] }}"
                                            {{ old('user_id') == $user['id'] ? 'selected' : '' }}>
                                            {{ $user['name'] }}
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
                                    placeholder="Write your amazing post content here...">{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            <div class="d-flex justify-content-end">
                                <a href="{{ route('posts.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> Publish Post
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
