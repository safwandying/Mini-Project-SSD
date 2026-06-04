@extends('layouts.app')
@section('title','Admin Dashboard')
@section('container-class','')
@section('content')
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div style="font-size:.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;margin-bottom:1rem;padding:0 4px">Admin Panel</div>
    <a href="{{ route('admin.dashboard') }}"    class="admin-nav-item active">📊 Dashboard</a>
    <a href="{{ route('admin.products.index') }}" class="admin-nav-item">📦 Products</a>
    <a href="{{ route('admin.orders') }}"        class="admin-nav-item">📋 Orders</a>
    <a href="{{ route('admin.users') }}"         class="admin-nav-item">👥 Users</a>
    <a href="{{ route('admin.audit-logs') }}"    class="admin-nav-item">🔍 Audit Logs</a>
  </aside>
  <div class="admin-content">
    <div class="page-hdr"><div><h1>Dashboard</h1><p>SecureShop overview — <span style="color:var(--warning)">Admin access only</span></p></div></div>
    <div class="grid grid-stat" style="margin-bottom:2rem">
      <div class="stat-card"><div class="stat-label">Users</div><div class="stat-value" style="color:var(--accent2)">{{ $stats['total_users'] }}</div></div>
      <div class="stat-card"><div class="stat-label">Products</div><div class="stat-value" style="color:var(--success)">{{ $stats['total_products'] }}</div></div>
      <div class="stat-card"><div class="stat-label">Orders</div><div class="stat-value">{{ $stats['total_orders'] }}</div></div>
      <div class="stat-card"><div class="stat-label">Pending</div><div class="stat-value" style="color:var(--warning)">{{ $stats['pending_orders'] }}</div></div>
      <div class="stat-card"><div class="stat-label">Revenue</div><div class="stat-value" style="color:var(--success);font-size:1.3rem">RM {{ number_format($stats['revenue'],2) }}</div></div>
    </div>
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem">
        <div style="font-weight:600">Recent Security Events</div>
        <a href="{{ route('admin.audit-logs') }}" class="btn btn-ghost btn-sm">View all →</a>
      </div>
      @foreach($recentLogs as $log)
        @php $c=match(true){str_contains($log->event,'failed')||str_contains($log->event,'unauthorized')=>'danger',str_contains($log->event,'limited')=>'warning',str_contains($log->event,'success')||str_contains($log->event,'created')||str_contains($log->event,'registered')=>'success',default=>'info'} @endphp
        <div class="log-row">
          <div class="log-dot" style="background:{{ $c==='success'?'var(--success)':($c==='danger'?'var(--danger)':($c==='warning'?'var(--warning)':'#38bdf8')) }}"></div>
          <div style="flex:1">
            <span class="tag tag-{{ $c }}" style="font-size:.68rem">{{ $log->event }}</span>
            <span style="color:var(--muted);font-size:.82rem;margin-left:8px">{{ Str::limit($log->description,70) }}</span>
          </div>
          <div style="font-size:.72rem;color:var(--muted);white-space:nowrap">{{ $log->ip_address }}</div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
