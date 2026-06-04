@extends('layouts.app')
@section('title','Cart')
@section('content')
<div style="max-width:760px;margin:0 auto">
  <div class="page-hdr"><div><h1>Your Cart</h1><p>{{ count($cart) }} item(s)</p></div></div>
  @if(empty($cart))
    <div class="card" style="text-align:center;padding:4rem">
      <p style="font-size:3rem;margin-bottom:1rem">🛒</p>
      <p style="color:var(--muted);margin-bottom:1.5rem">Your cart is empty.</p>
      <a href="{{ route('products.index') }}" class="btn btn-primary">Browse Products</a>
    </div>
  @else
    <div class="card" style="margin-bottom:1.25rem">
      <table class="table">
        <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
          @foreach($cart as $id=>$item)
          <tr>
            <td style="font-weight:500">{{ $item['name'] }}</td>
            <td style="font-family:'DM Mono',monospace">RM {{ number_format($item['price'],2) }}</td>
            <td>{{ $item['qty'] }}</td>
            <td style="font-family:'DM Mono',monospace;font-weight:600">RM {{ number_format($item['price']*$item['qty'],2) }}</td>
            <td>
              <form method="POST" action="{{ route('cart.remove',$id) }}">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
        <span style="color:var(--muted)">Total</span>
        <span style="font-size:1.5rem;font-weight:700;color:var(--accent2);font-family:'DM Mono',monospace">RM {{ number_format($total,2) }}</span>
      </div>
      <form method="POST" action="{{ route('cart.checkout') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Order Notes (optional)</label>
          <textarea name="notes" class="form-control" rows="2" maxlength="500" placeholder="Special instructions…"></textarea>
        </div>
        <button type="submit" class="btn btn-success btn-full btn-lg">Place Order</button>
      </form>
    </div>
  @endif
</div>
@endsection
