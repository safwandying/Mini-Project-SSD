@extends('layouts.app')
@section('title','Audit Logs')
@section('container-class','')
@section('content')
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div style="font-size:.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;margin-bottom:1rem;padding:0 4px">Admin Panel</div>
    <a href="{{ route('admin.dashboard') }}"      class="admin-nav-item">📊 Dashboard</a>
    <a href="{{ route('admin.products.index') }}" class="admin-nav-item">📦 Products</a>
    <a href="{{ route('admin.orders') }}"         class="admin-nav-item">📋 Orders</a>
    <a href="{{ route('admin.users') }}"          class="admin-nav-item">👥 Users</a>
    <a href="{{ route('admin.audit-logs') }}"     class="admin-nav-item active">🔍 Audit Logs</a>
  </aside>
  <div class="admin-content">
    <div class="page-hdr"><div><h1>Audit Logs</h1><p>Security event log — OWASP ASVS V7 · No passwords/tokens stored</p></div></div>
    <div class="card" style="margin-bottom:1.5rem">
      <form method="GET" action="{{ route('admin.audit-logs') }}" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end">
        <div style="flex:1;min-width:160px">
          <label class="form-label">Event Type</label>
          <select name="event" class="form-control">
            <option value="">All Events</option>
            @foreach($allowed as $ev)<option value="{{ $ev }}" @selected(request('event')===$ev)>{{ $ev }}</option>@endforeach
          </select>
        </div>
        <div><label class="form-label">From</label><input type="date" name="from" class="form-control" value="{{ request('from') }}"></div>
        <div><label class="form-label">To</label><input type="date" name="to" class="form-control" value="{{ request('to') }}"></div>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('admin.audit-logs') }}" class="btn btn-outline">Clear</a>
      </form>
    </div>
    <div class="card">
      <table class="table">
        <thead><tr><th>#</th><th>Time</th><th>Event</th><th>User</th><th>Description</th><th>IP</th></tr></thead>
        <tbody>
          @forelse($logs as $log)
            @php $c=match(true){str_contains($log->event,'failed')||str_contains($log->event,'unauthorized')=>'danger',str_contains($log->event,'limited')=>'warning',str_contains($log->event,'success')||str_contains($log->event,'created')||str_contains($log->event,'registered')=>'success',default=>'info'} @endphp
            <tr>
              <td style="font-family:'DM Mono',monospace;color:var(--muted);font-size:.8rem">{{ $log->id }}</td>
              <td style="font-size:.8rem;white-space:nowrap;color:var(--muted)">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
              <td><span class="tag tag-{{ $c }}" style="font-size:.68rem">{{ $log->event }}</span></td>
              <td style="font-size:.85rem">{{ $log->user->name ?? 'Guest' }}<div style="font-size:.72rem;color:var(--muted)">{{ optional($log->user)->email }}</div></td>
              <td style="font-size:.82rem;color:var(--muted)">{{ $log->description }}</td>
              <td style="font-family:'DM Mono',monospace;font-size:.8rem">{{ $log->ip_address }}</td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:2rem">No logs found.</td></tr>
          @endforelse
        </tbody>
      </table>
      <div style="margin-top:1.5rem;display:flex;justify-content:center">{{ $logs->withQueryString()->links() }}</div>
    </div>
  </div>
</div>
@endsection
