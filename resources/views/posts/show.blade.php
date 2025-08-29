@extends('layouts.app')

@section('content')
<div class="container" style="max-width:700px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
      <h3 class="mb-0">{{ $post->title }}</h3>
    </div>
    <div class="card-body" >
      <div class="mb-3 text-muted" style="font-size: 0.95rem;">
        <span><i class="bi bi-person"></i> {{ $post->user->name }}</span>
        &nbsp;|&nbsp;
        <span><i class="bi bi-clock"></i> {{ $post->created_at->format('Y-m-d H:i') }}</span>
      </div>
      <p class="card-text" style="font-size:1.15rem; line-height:1.8;">
        {{ $post->content }}
      </p>
      <div class="mt-4 d-flex gap-2">
        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Back to Posts</a>
        @auth
          @if(auth()->id() == $post->user_id)
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure?');" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger">Delete</button>
            </form>
          @endif
        @endauth
      </div>
    </div>
  </div>
</div>
@endsection