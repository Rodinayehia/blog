@extends('layouts.app')

@section('content')
<div class="container" style="max-width:600px;">
  <div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
      <h4 class="mb-0">Edit Post</h4>
    </div>
    <div class="card-body">
      <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
          @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Content</label>
          <textarea name="content" rows="6" class="form-control" required>{{ old('content', $post->content) }}</textarea>
          @error('content') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex justify-content-between">
          <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" class="btn btn-warning">Update Post</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection