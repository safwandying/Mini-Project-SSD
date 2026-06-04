@extends('layouts.app')
@section('title',$product->name)
@section('content')
<div style="max-width:800px;margin:0 auto">
  <a href="{{ route('products.index') }}" style="color:var(--muted);font-size:.875rem">&larr; Back to shop</a>
  <div class="card" style="margin-top:1.5rem;display:grid;grid-template-columns:1fr 1fr;gap:2rem">
    <div style="background:var(--surface2);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:6rem;min-height:260px">{{ $product->emoji }}</div>
    <div style="display:flex;flex-direction:column;justify-content:space-between">
      <div>
        <div style="margin-bottom:8px"><span class="tag tag-accent">{{ ucfirst($product->category) }}</span>@if($product->stock<10&&$product->stock>0)<span class="tag tag-warning" style="margin-left:6px">Low Stock</span>@endif</div>
        <h1 style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;margin-bottom:1rem">{{ $product->name }}</h1>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.7;margin-bottom:1.5rem">{{ $product->description }}</p>
        <div style="font-size:1.8rem;font-weight:700;color:var(--accent2);font-family:'DM Mono',monospace;margin-bottom:6px">RM {{ number_format($product->price,2) }}</div>
        <div style="font-size:.85rem;color:var(--muted);margin-bottom:1.5rem">{{ $product->stock }} units in stock</div>
      </div>
      @auth
        @if($product->stock>0)
          <form method="POST" action="{{ route('cart.add',$product) }}">
            @csrf
            <div class="form-group">
              <label class="form-label">Quantity</label>
              <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ min($product->stock,99) }}" style="width:100px">
            </div>
            <button type="submit" class="btn btn-primary">Add to Cart</button>
          </form>
        @else
          <div class="alert alert-error">Out of stock</div>
        @endif
      @else
        <a href="{{ route('login') }}" class="btn btn-primary">Login to Purchase</a>
      @endauth
    </div>
  </div>
</div>
@endsection
