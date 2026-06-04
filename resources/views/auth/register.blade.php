@extends('layouts.app')
@section('title','Register')
@section('container-class','class="container-sm"')
@section('content')
<div style="max-width:460px;margin:3rem auto">
  <h1 style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;letter-spacing:-1px;margin-bottom:.25rem">Create account</h1>
  <p style="color:var(--muted);margin-bottom:2rem">Join SecureShop today</p>
  <div class="card">
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Full name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required maxlength="100" autocomplete="name">
        @error('name') <div class="form-error">{{ $message }}</div> @enderror
      </div>
      <div class="form-group">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required maxlength="255" autocomplete="email">
        @error('email') <div class="form-error">{{ $message }}</div> @enderror
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required minlength="8" maxlength="255" autocomplete="new-password">
        <div class="form-hint">Min 8 chars · uppercase · lowercase · number · special character</div>
        @error('password') <div class="form-error">{{ $message }}</div> @enderror
      </div>
      <div class="form-group">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
      </div>
      <button type="submit" class="btn btn-primary btn-full btn-lg">Create Account</button>
    </form>
  </div>
  <p style="text-align:center;margin-top:1rem;font-size:.875rem;color:var(--muted)">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
</div>
@endsection
