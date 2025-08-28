@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">Posts</h2>

@if(session('success'))
  <div class="alert alert-success text-center my-3">
    {{ session('success') }}
  </div>
@endif

<div class="row justify-content-center">
  @forelse($posts as $post)
    <div class="col-md-8 mb-4">
      <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body" >
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h4 class="card-title mb-0">
              <a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-dark">
                {{ $post->title }}
              </a>
            </h4>
            @auth
              @if(auth()->id() == $post->user_id)
                <div class="d-flex gap-2">
                  <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                  <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure?');" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                  </form>
                </div>
              @endif
            @endauth
          </div>
          <hr>
          <p class="card-text" style="font-size:1.1rem; line-height:1.7;">
            {{ Str::limit($post->content, 200) }}
          </p>
          <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
              <span class="badge bg-primary">
                <i class="bi bi-person"></i> {{ $post->user->name }}
              </span>
              <span class="text-muted ms-2" style="font-size:0.95rem;">
                <i class="bi bi-clock"></i> {{ $post->created_at->diffForHumans() }}
              </span>
            </div>
            <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">Read more</a>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="alert alert-info text-center my-5" role="alert" style="font-size:1.2rem;">
      No posts found
    </div>
  @endforelse
</div>

<div class="d-flex justify-content-center">
  {{ $posts->links() }}
</div>
@endsection
