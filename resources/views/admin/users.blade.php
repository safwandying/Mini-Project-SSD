@extends('layouts.app')
@section('title','Manage Users')
@section('container-class','')
@section('content')
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div style="font-size:.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;margin-bottom:1rem;padding:0 4px">Admin Panel</div>
    <a href="{{ route('admin.dashboard') }}"      class="admin-nav-item">📊 Dashboard</a>
    <a href="{{ route('admin.products.index') }}" class="admin-nav-item">📦 Products</a>
    <a href="{{ route('admin.orders') }}"         class="admin-nav-item">📋 Orders</a>
    <a href="{{ route('admin.users') }}"          class="admin-nav-item active">👥 Users</a>
    <a href="{{ route('admin.audit-logs') }}"     class="admin-nav-item">🔍 Audit Logs</a>
  </aside>
  <div class="admin-content">
    <div class="page-hdr"><div><h1>Users</h1><p>{{ $users->total() }} registered accounts</p></div></div>
    <div class="card">
      <table class="table">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Action</th></tr></thead>
        <tbody>
          @foreach($users as $user)
          <tr>
            <td style="font-family:'DM Mono',monospace;color:var(--muted)">{{ $user->id }}</td>
            <td style="font-weight:500">{{ $user->name }}</td>
            <td style="color:var(--muted);font-size:.85rem">{{ $user->email }}</td>
            <td><span class="tag {{ $user->isAdmin()?'tag-warning':'tag-accent' }}">{{ $user->role }}</span></td>
            <td><span class="tag {{ $user->is_active?'tag-success':'tag-danger' }}">{{ $user->is_active?'Active':'Banned' }}</span></td>
            <td style="font-size:.8rem;color:var(--muted)">{{ $user->created_at->format('d M Y') }}</td>
            <td>
              @if(!$user->isAdmin())
                <form method="POST" action="{{ route('admin.users.toggle',$user) }}">
                  @csrf
                  <button type="submit" class="btn btn-sm {{ $user->is_active?'btn-danger':'btn-outline' }}">
                    {{ $user->is_active?'Ban':'Activate' }}
                  </button>
                </form>
              @else
                <span style="color:var(--muted);font-size:.8rem">Protected</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      <div style="margin-top:1.5rem;display:flex;justify-content:center">{{ $users->links() }}</div>
    </div>
  </div>
</div>
@endsection
