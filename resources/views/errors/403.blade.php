@extends('layouts.app')
@section('title','403 Forbidden')
@section('content')
<div style="text-align:center;padding:6rem 2rem;max-width:480px;margin:0 auto">
  <div style="font-size:4rem;margin-bottom:1rem">🚫</div>
  <h1 style="font-family:'Syne',sans-serif;font-size:4rem;font-weight:800;color:var(--danger);letter-spacing:-2px">403</h1>
  <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:1rem">Access Forbidden</h2>
  <p style="color:var(--muted);margin-bottom:2rem">You don't have permission to view this page. This incident has been logged.</p>
  <div style="font-family:'DM Mono',monospace;font-size:.72rem;color:var(--muted);margin-bottom:2rem">OWASP ASVS V4 · No stack trace exposed · Audit logged</div>
  <a href="{{ route('home') }}" class="btn btn-primary">Go Home</a>
</div>
@endsection
