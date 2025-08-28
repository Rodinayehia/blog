@extends('layouts.app')

@section('content')
<div class="container" style="max-width:600px;">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">New post</h4>
    </div>
    <div class="card-body">
      <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
          @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Content</label>
          <textarea name="content" rows="6" class="form-control" required>{{ old('body') }}</textarea>
          @error('body') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-success w-100">Publish</button>
      </form>
    </div>
  </div>
</div>
@endsection