
@extends('layouts.app')

@section('content')
<div class="container" style="max-width:400px;">
  <h2 class="mb-4 text-center">Create account</h2>
  <form action="{{ url('/register') }}" method="POST" class="border p-4 rounded bg-light shadow-sm">
    @csrf
    <div class="mb-3 text-start">
      <label class="form-label">Name</label>
      <input name="name" value="{{ old('name') }}" required class="form-control">
      @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3 text-start">
      <label class="form-label">Email</label>
      <input name="email" type="email" value="{{ old('email') }}" required class="form-control">
      @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3 text-start">
      <label class="form-label">password</label>
      <input name="password" type="password" required class="form-control">
    </div>
    <div class="mb-3 text-start">
      <label class="form-label">Password confirmation</label>
      <input name="password_confirmation" type="password" required class="form-control">
      @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-success w-100">Create account</button>
  </form>
</div>
@endsection