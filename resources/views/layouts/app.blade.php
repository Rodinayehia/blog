<!doctype html>
<html lang="ar" dir="ltl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>{{ $title ?? 'Blog' }}</title>
</head>
<body style="max-width: 900px; margin: 2rem auto; font-family: sans-serif;"> 
  
<nav class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <a href="{{ route('posts.index') }}" class="btn btn-outline-primary me-2">Home</a>
      @auth
        <a href="{{ route('posts.create') }}" class="btn btn-outline-success">New post</a>
      @endauth
    </div>
    <div class="d-flex align-items-center gap-2">
      @auth
        <span class="fw-bold text-primary">Welcome {{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="btn btn-danger btn-sm ms-2">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn btn-outline-secondary me-2">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
      @endauth
    </div>
</nav>

    

  @if(session('success'))
    <p style="background:#e6ffed; padding:8px; border:1px solid #b2f5ea;">{{ session('success') }}</p>
  @endif

  <main style="margin-top:1.5rem;">
    @yield('content')
  </main>
</body>
</html>

