@extends('layouts.app')
@section('title','Admin Orders')
@section('container-class','')
@section('content')
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div style="font-size:.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;margin-bottom:1rem;padding:0 4px">Admin Panel</div>
    <a href="{{ route('admin.dashboard') }}"      class="admin-nav-item">📊 Dashboard</a>
    <a href="{{ route('admin.products.index') }}" class="admin-nav-item">📦 Products</a>
    <a href="{{ route('admin.orders') }}"         class="admin-nav-item active">📋 Orders</a>
    <a href="{{ route('admin.users') }}"          class="admin-nav-item">👥 Users</a>
    <a href="{{ route('admin.audit-logs') }}"     class="admin-nav-item">🔍 Audit Logs</a>
  </aside>
  <div class="admin-content">
    <div class="page-hdr"><div><h1>Orders</h1><p>All customer orders</p></div></div>
    <div style="display:flex;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap">
      <a href="{{ route('admin.orders') }}" class="btn btn-sm {{ !request('status')?'btn-primary':'btn-outline' }}">All</a>
      @foreach($statuses as $s)
        <a href="{{ route('admin.orders',['status'=>$s]) }}" class="btn btn-sm {{ request('status')===$s?'btn-primary':'btn-outline' }}">{{ ucfirst($s) }}</a>
      @endforeach
    </div>
    <div class="card">
      <table class="table">
        <thead><tr><th>Order #</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Update</th></tr></thead>
        <tbody>
          @php $sc=['pending'=>'warning','processing'=>'info','completed'=>'success','cancelled'=>'danger'] @endphp
          @forelse($orders as $order)
          <tr>
            <td style="font-family:'DM Mono',monospace">#{{ $order->id }}</td>
            <td>{{ $order->user->name }}<div style="font-size:.75rem;color:var(--muted)">{{ $order->user->email }}</div></td>
            <td style="font-size:.85rem;color:var(--muted)">{{ $order->created_at->format('d M Y H:i') }}</td>
            <td style="font-family:'DM Mono',monospace;font-weight:600">RM {{ number_format($order->total_amount,2) }}</td>
            <td><span class="tag tag-{{ $sc[$order->status]??'muted' }}">{{ ucfirst($order->status) }}</span></td>
            <td>
              <form method="POST" action="{{ route('admin.orders.status',$order) }}" style="display:flex;gap:6px">
                @csrf @method('PUT')
                <select name="status" class="form-control" style="width:auto;padding:5px 10px;font-size:.8rem">
                  @foreach($statuses as $s)<option value="{{ $s }}" @selected($order->status===$s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Update</button>
              </form>
            </td>
          </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:2rem">No orders found.</td></tr>
          @endforelse
        </tbody>
      </table>
      <div style="margin-top:1.5rem;display:flex;justify-content:center">{{ $orders->withQueryString()->links() }}</div>
    </div>
  </div>
</div>
@endsection
