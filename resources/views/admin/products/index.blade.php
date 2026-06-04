@extends('layouts.app')
@section('title','Manage Products')
@section('container-class','')
@section('content')
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div style="font-size:.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;margin-bottom:1rem;padding:0 4px">Admin Panel</div>
    <a href="{{ route('admin.dashboard') }}"      class="admin-nav-item">📊 Dashboard</a>
    <a href="{{ route('admin.products.index') }}" class="admin-nav-item active">📦 Products</a>
    <a href="{{ route('admin.orders') }}"         class="admin-nav-item">📋 Orders</a>
    <a href="{{ route('admin.users') }}"          class="admin-nav-item">👥 Users</a>
    <a href="{{ route('admin.audit-logs') }}"     class="admin-nav-item">🔍 Audit Logs</a>
  </aside>
  <div class="admin-content">
    <div class="page-hdr">
      <div><h1>Products</h1><p>{{ $products->total() }} total products</p></div>
      <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ New Product</a>
    </div>
    <div class="card">
      <table class="table">
        <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          @forelse($products as $p)
          <tr>
            <td style="font-family:'DM Mono',monospace;color:var(--muted)">{{ $p->id }}</td>
            <td style="font-weight:500"><span style="margin-right:6px">{{ $p->emoji }}</span>{{ $p->name }}</td>
            <td><span class="tag tag-accent">{{ $p->category }}</span></td>
            <td style="font-family:'DM Mono',monospace">RM {{ number_format($p->price,2) }}</td>
            <td style="color:{{ $p->stock<5?'var(--danger)':'inherit' }}">{{ $p->stock }}</td>
            <td><span class="tag {{ $p->is_active?'tag-success':'tag-danger' }}">{{ $p->is_active?'Active':'Inactive' }}</span></td>
            <td style="display:flex;gap:6px">
              <a href="{{ route('admin.products.edit',$p) }}" class="btn btn-outline btn-sm">Edit</a>
              <form method="POST" action="{{ route('admin.products.destroy',$p) }}" onsubmit="return confirm('Delete this product?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:2rem">No products. <a href="{{ route('admin.products.create') }}">Create one</a></td></tr>
          @endforelse
        </tbody>
      </table>
      <div style="margin-top:1.5rem;display:flex;justify-content:center">{{ $products->links() }}</div>
    </div>
  </div>
</div>
@endsection
