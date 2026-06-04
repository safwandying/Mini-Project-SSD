@extends('layouts.app')
@section('title','Order #'.$order->id)
@section('content')
<div style="max-width:700px;margin:0 auto">
  <a href="{{ route('orders.index') }}" style="color:var(--muted);font-size:.875rem">&larr; My Orders</a>
  <div class="page-hdr" style="margin-top:1rem"><div><h1>Order #{{ $order->id }}</h1><p>{{ $order->created_at->format('d M Y, H:i') }}</p></div></div>
  <div class="card" style="margin-bottom:1rem">
    <table class="table">
      <thead><tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
      <tbody>
        @foreach($order->items as $item)
        <tr>
          <td>{{ $item->product->name ?? 'Deleted product' }}</td>
          <td>{{ $item->quantity }}</td>
          <td style="font-family:'DM Mono',monospace">RM {{ number_format($item->unit_price,2) }}</td>
          <td style="font-family:'DM Mono',monospace;font-weight:600">RM {{ number_format($item->unit_price*$item->quantity,2) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div style="text-align:right;padding-top:1rem;border-top:1px solid var(--border);margin-top:1rem">
      <span style="font-size:1.2rem;font-weight:700;color:var(--accent2);font-family:'DM Mono',monospace">Total: RM {{ number_format($order->total_amount,2) }}</span>
    </div>
  </div>
  @if($order->notes)<div class="card"><div style="font-size:.85rem;color:var(--muted);margin-bottom:4px">Notes</div><p>{{ $order->notes }}</p></div>@endif
</div>
@endsection
