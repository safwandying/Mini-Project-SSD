@extends('layouts.app')
@section('title','My Orders')
@section('content')
<div class="page-hdr"><div><h1>My Orders</h1><p>Your order history</p></div></div>
@if($orders->isEmpty())
  <div class="card" style="text-align:center;padding:4rem">
    <p style="color:var(--muted);margin-bottom:1.5rem">No orders yet.</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary">Start Shopping</a>
  </div>
@else
  <div class="card">
    <table class="table">
      <thead><tr><th>Order #</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
      <tbody>
        @foreach($orders as $order)
        @php $sc=['pending'=>'warning','processing'=>'info','completed'=>'success','cancelled'=>'danger'] @endphp
        <tr>
          <td style="font-family:'DM Mono',monospace">#{{ $order->id }}</td>
          <td style="color:var(--muted);font-size:.85rem">{{ $order->created_at->format('d M Y, H:i') }}</td>
          <td>{{ $order->items->count() }} item(s)</td>
          <td style="font-family:'DM Mono',monospace;font-weight:600">RM {{ number_format($order->total_amount,2) }}</td>
          <td><span class="tag tag-{{ $sc[$order->status]??'muted' }}">{{ ucfirst($order->status) }}</span></td>
          <td><a href="{{ route('orders.show',$order->id) }}" class="btn btn-outline btn-sm">View</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="margin-top:1.5rem;display:flex;justify-content:center">{{ $orders->links() }}</div>
@endif
@endsection
