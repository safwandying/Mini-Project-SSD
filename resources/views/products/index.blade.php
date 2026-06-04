@extends('layouts.app')
@section('title','Shop')
@section('content')
<div style="background:radial-gradient(ellipse 80% 50% at 50% 0%,rgba(91,110,245,.1) 0%,transparent 65%);padding:2.5rem 0 1.5rem;margin:-2.5rem -1.5rem 2rem;padding-left:1.5rem;padding-right:1.5rem">
  <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:1.25rem">
    @foreach(['✓ A1 Input Val','✓ A2 Auth','✓ A3 XSS','✓ A5 RBAC','✓ A6 Data Protect','✓ A7 Errors','✓ A8 CSRF','✓ A9 Logging'] as $b)
      <span class="sec-badge">{{ $b }}</span>
    @endforeach
  </div>
  <h1 style="font-family:'Syne',sans-serif;font-size:2.4rem;font-weight:800;letter-spacing:-1.5px;margin-bottom:.5rem">Secure by design.<br><em style="color:var(--accent2);font-style:normal">Shop with confidence.</em></h1>
  <p style="color:var(--muted);max-width:520px;font-size:.95rem">OWASP Top 10 compliant e-commerce — Laravel 11 · MySQL · bcrypt · CSRF · RBAC</p>
</div>

<form method="GET" action="{{ route('products.index') }}" class="search-row">
  <input type="text" name="search" class="form-control" placeholder="Search products…" value="{{ request('search') }}" maxlength="100">
  <select name="category" class="form-control" style="max-width:180px">
    <option value="">All Categories</option>
    @foreach(['electronics','clothing','books','food','home','other'] as $c)
      <option value="{{ $c }}" @selected(request('category')===$c)>{{ ucfirst($c) }}</option>
    @endforeach
  </select>
  <button type="submit" class="btn btn-primary">Search</button>
  @if(request('search')||request('category'))<a href="{{ route('products.index') }}" class="btn btn-outline">Clear</a>@endif
</form>

@if($products->isEmpty())
  <div class="card" style="text-align:center;padding:4rem"><p style="color:var(--muted)">No products found.</p></div>
@else
  <div class="grid grid-4">
    @foreach($products as $product)
    <div class="product-card">
      <div class="product-img">{{ $product->emoji }}</div>
      <div class="product-body">
        {{-- {{ }} auto-escapes — XSS prevention (OWASP A3) --}}
        <div class="product-name">{{ $product->name }}</div>
        <div class="product-desc">{{ Str::limit($product->description,85) }}</div>
        <div class="product-footer">
          <span class="product-price">RM {{ number_format($product->price,2) }}</span>
          <a href="{{ route('products.show',$product) }}" class="btn btn-outline btn-sm">View</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  <div style="margin-top:2rem;display:flex;justify-content:center">{{ $products->withQueryString()->links() }}</div>
@endif
@endsection
