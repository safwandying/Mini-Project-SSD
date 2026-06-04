@extends('layouts.app')
@section('title', isset($product) ? 'Edit Product' : 'New Product')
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
      <div><h1>{{ isset($product) ? 'Edit Product' : 'New Product' }}</h1></div>
      <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
    </div>
    <div class="card" style="max-width:640px">
      <form method="POST"
        action="{{ isset($product) ? route('admin.products.update',$product) : route('admin.products.store') }}"
        enctype="multipart/form-data">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div class="form-group">
          <label class="form-label">Product Name</label>
          <input type="text" name="name" class="form-control" value="{{ old('name',$product->name??'') }}" required minlength="2" maxlength="200">
          @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="4" required minlength="10" maxlength="2000">{{ old('description',$product->description??'') }}</textarea>
          @error('description')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
          <div class="form-group">
            <label class="form-label">Price (RM)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price',$product->price??'') }}" required step="0.01" min="0.01" max="99999.99">
            @error('price')<div class="form-error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock',$product->stock??0) }}" required min="0" max="100000">
            @error('stock')<div class="form-error">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Category</label>
          <select name="category" class="form-control" required>
            @foreach(['electronics','clothing','books','food','home','other'] as $c)
              <option value="{{ $c }}" @selected(old('category',$product->category??'')===$c)>{{ ucfirst($c) }}</option>
            @endforeach
          </select>
          @error('category')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Image @if(isset($product)&&$product->image_path)<span style="color:var(--muted);font-weight:400">(leave blank to keep current)</span>@endif</label>
          <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" {{ !isset($product)?'required':'' }}>
          <div class="form-hint">JPG, PNG, WEBP only · Max 2MB · Stored securely outside webroot as UUID</div>
          @error('image')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group" style="display:flex;align-items:center;gap:8px">
          <input type="checkbox" name="is_active" id="active" value="1" @checked(old('is_active',$product->is_active??true))>
          <label for="active" style="font-size:.875rem">Active (visible to users)</label>
        </div>
        <button type="submit" class="btn btn-primary">{{ isset($product) ? 'Update Product' : 'Create Product' }}</button>
      </form>
    </div>
  </div>
</div>
@endsection
