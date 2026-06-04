@extends('layouts.app')
@section('title','500 Server Error')
@section('content')
<div style="text-align:center;padding:6rem 2rem;max-width:480px;margin:0 auto">
  <div style="font-size:4rem;margin-bottom:1rem">⚠️</div>
  <h1 style="font-family:'Syne',sans-serif;font-size:4rem;font-weight:800;color:var(--warning);letter-spacing:-2px">500</h1>
  <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:1rem">Server Error</h2>
  <p style="color:var(--muted);margin-bottom:2rem">Something went wrong. Error details logged server-side only — no stack trace exposed.</p>
  <a href="{{ route('home') }}" class="btn btn-primary">Go Home</a>
</div>
@endsection
