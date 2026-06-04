@extends('layouts.app')
@section('title','Login')
@section('container-class','class="container-sm"')
@section('content')
<div style="max-width:440px;margin:3rem auto">
  <h1 style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;letter-spacing:-1px;margin-bottom:.25rem">Welcome back</h1>
  <p style="color:var(--muted);margin-bottom:2rem">Sign in to your SecureShop account</p>
  <div class="card">
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autocomplete="email" maxlength="255">
        @error('email') <div class="form-error">{{ $message }}</div> @enderror
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required minlength="8" maxlength="255" autocomplete="current-password">
        @error('password') <div class="form-error">{{ $message }}</div> @enderror
      </div>
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:1.25rem">
        <input type="checkbox" name="remember" id="rem" value="1">
        <label for="rem" style="font-size:.875rem;color:var(--muted)">Remember me</label>
      </div>
      <button type="submit" class="btn btn-primary btn-full btn-lg">Sign in</button>
    </form>
    <div style="margin-top:1rem;padding:10px;background:var(--surface2);border-radius:var(--rs);font-size:.8rem;color:var(--muted)">
      <strong>Demo:</strong> user@secureshop.com / User@1234!<br>
      <strong>Admin:</strong> admin@secureshop.com / Admin@1234!
    </div>
  </div>
  <p style="text-align:center;margin-top:1rem;font-size:.875rem;color:var(--muted)">No account? <a href="{{ route('register') }}">Create one</a></p>
  <div style="margin-top:1.5rem;padding:12px;background:var(--surface2);border-radius:var(--rs);border:1px solid var(--border)">
    <div style="font-size:.72rem;color:var(--muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px">Security controls active</div>
    <div style="display:flex;flex-wrap:wrap;gap:6px">
      <span class="sec-badge">🔒 bcrypt</span><span class="sec-badge">🛡️ CSRF</span><span class="sec-badge">⏱ Rate limit 5/min</span><span class="sec-badge">🔄 Session regen</span><span class="sec-badge">📋 Audit log</span>
    </div>
  </div>
</div>
@endsection
