<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','SecureShop') — IKB21503</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{--bg:#0c0e14;--surface:#13151f;--surface2:#1a1d2b;--surface3:#222638;--border:#2a2e45;--accent:#5b6ef5;--accent2:#7c8cf8;--danger:#ef4545;--success:#22c77e;--warning:#f5a623;--text:#e8eaf6;--muted:#7b82a8;--r:12px;--rs:8px}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;font-size:15px;line-height:1.6}
a{color:var(--accent2);text-decoration:none}a:hover{color:#fff}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:var(--bg)}::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px}
.nav{position:sticky;top:0;z-index:200;background:rgba(12,14,20,.9);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 2rem;height:62px}
.nav-brand{font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:800;color:#fff;letter-spacing:-1px}
.nav-brand span{color:var(--accent2)}
.nav-links{display:flex;align-items:center;gap:.25rem}
.nav-links a,.nav-links button{background:none;border:none;color:var(--muted);font-size:.875rem;font-weight:500;padding:6px 14px;border-radius:var(--rs);cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .2s}
.nav-links a:hover,.nav-links button:hover{color:var(--text);background:var(--surface2)}
.nav-pill{background:var(--accent);color:#fff;padding:7px 18px;border-radius:20px;font-size:.85rem;font-weight:500;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;transition:background .2s}
.nav-pill:hover{background:var(--accent2)}
.nav-sep{width:1px;height:24px;background:var(--border);margin:0 8px}
.badge-admin{background:var(--danger);color:#fff;font-size:.65rem;font-weight:700;padding:1px 6px;border-radius:10px;margin-left:4px;font-family:'DM Mono',monospace}
.user-chip{display:flex;align-items:center;gap:8px;padding:4px 12px 4px 4px;background:var(--surface2);border-radius:20px;border:1px solid var(--border);font-size:.82rem;color:var(--muted)}
.avatar{width:28px;height:28px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;color:#fff;font-family:'Syne',sans-serif}
.container{max-width:1180px;margin:0 auto;padding:2.5rem 1.5rem}
.container-sm{max-width:500px;margin:0 auto;padding:2.5rem 1.5rem}
.container-md{max-width:820px;margin:0 auto;padding:2.5rem 1.5rem}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:1.75rem}
.card-sm{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:1.25rem}
.alert{padding:12px 16px;border-radius:var(--rs);font-size:.875rem;margin-bottom:1.25rem;border:1px solid}
.alert-success{background:rgba(34,199,126,.08);border-color:rgba(34,199,126,.3);color:var(--success)}
.alert-error{background:rgba(239,69,69,.08);border-color:rgba(239,69,69,.3);color:var(--danger)}
.form-group{margin-bottom:1.25rem}
.form-label{display:block;font-size:.82rem;font-weight:500;margin-bottom:6px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px}
.form-control{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:var(--rs);padding:11px 14px;color:var(--text);font-size:.9rem;font-family:'DM Sans',sans-serif;transition:border-color .2s}
.form-control:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(91,110,245,.15)}
.form-control::placeholder{color:#4a5080}
.form-error{font-size:.78rem;color:var(--danger);margin-top:5px}
.form-hint{font-size:.78rem;color:var(--muted);margin-top:5px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:10px 22px;border-radius:var(--rs);font-size:.875rem;font-weight:500;cursor:pointer;border:none;transition:all .2s;font-family:'DM Sans',sans-serif;white-space:nowrap}
.btn:active{transform:scale(.97)}
.btn-primary{background:var(--accent);color:#fff}.btn-primary:hover{background:var(--accent2)}
.btn-danger{background:var(--danger);color:#fff}.btn-danger:hover{opacity:.85}
.btn-success{background:var(--success);color:#000}.btn-success:hover{opacity:.9}
.btn-outline{background:transparent;border:1px solid var(--border);color:var(--text)}.btn-outline:hover{border-color:var(--accent2);color:var(--accent2)}
.btn-ghost{background:transparent;border:none;color:var(--muted)}.btn-ghost:hover{color:var(--text)}
.btn-sm{padding:6px 14px;font-size:.8rem}.btn-full{width:100%}.btn-lg{padding:13px 28px;font-size:.95rem}
.tag{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:600;font-family:'DM Mono',monospace}
.tag-success{background:rgba(34,199,126,.12);color:var(--success)}
.tag-danger{background:rgba(239,69,69,.12);color:var(--danger)}
.tag-warning{background:rgba(245,166,35,.12);color:var(--warning)}
.tag-info{background:rgba(56,189,248,.12);color:#38bdf8}
.tag-accent{background:rgba(91,110,245,.15);color:var(--accent2)}
.tag-muted{background:var(--surface2);color:var(--muted)}
.table{width:100%;border-collapse:collapse;font-size:.875rem}
.table th{padding:10px 14px;text-align:left;border-bottom:1px solid var(--border);color:var(--muted);font-size:.72rem;text-transform:uppercase;letter-spacing:.7px;font-weight:500}
.table td{padding:12px 14px;border-bottom:1px solid rgba(42,46,69,.5)}
.table tr:last-child td{border-bottom:none}
.table tr:hover td{background:var(--surface2)}
.grid{display:grid;gap:1.25rem}
.grid-2{grid-template-columns:repeat(auto-fill,minmax(300px,1fr))}
.grid-4{grid-template-columns:repeat(auto-fill,minmax(210px,1fr))}
.grid-stat{grid-template-columns:repeat(auto-fill,minmax(160px,1fr))}
.page-hdr{margin-bottom:2rem;display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap}
.page-hdr h1{font-family:'Syne',sans-serif;font-size:1.7rem;font-weight:700;letter-spacing:-.5px}
.page-hdr p{color:var(--muted);font-size:.9rem;margin-top:3px}
.sec-badge{display:inline-flex;align-items:center;gap:5px;background:rgba(91,110,245,.1);border:1px solid rgba(91,110,245,.2);padding:4px 10px;border-radius:20px;font-size:.72rem;color:var(--accent2);font-family:'DM Mono',monospace}
footer{border-top:1px solid var(--border);text-align:center;padding:2rem;color:var(--muted);font-size:.8rem;margin-top:4rem}
footer code{font-family:'DM Mono',monospace;color:var(--accent2)}
.admin-layout{display:grid;grid-template-columns:200px 1fr;min-height:calc(100vh - 62px)}
.admin-sidebar{background:var(--surface);border-right:1px solid var(--border);padding:1.5rem 1rem}
.admin-nav-item{display:flex;align-items:center;gap:8px;padding:9px 12px;border-radius:var(--rs);color:var(--muted);font-size:.875rem;font-weight:500;cursor:pointer;transition:all .2s;margin-bottom:2px;border:none;background:none;font-family:'DM Sans',sans-serif;width:100%;text-align:left;text-decoration:none}
.admin-nav-item:hover{color:var(--text);background:var(--surface2)}
.admin-nav-item.active{color:var(--accent2);background:var(--surface2)}
.admin-content{padding:2rem}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:1.25rem}
.stat-label{font-size:.75rem;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;margin-bottom:6px}
.stat-value{font-size:1.8rem;font-weight:700;font-family:'Syne',sans-serif;letter-spacing:-1px}
.log-row{display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid rgba(42,46,69,.4);font-size:.85rem}
.log-row:last-child{border-bottom:none}
.log-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;margin-top:6px}
.product-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;display:flex;flex-direction:column;transition:border-color .25s,transform .25s,box-shadow .25s}
.product-card:hover{border-color:var(--accent);transform:translateY(-3px);box-shadow:0 12px 40px rgba(91,110,245,.15)}
.product-img{height:160px;background:var(--surface2);display:flex;align-items:center;justify-content:center;font-size:3.5rem;border-bottom:1px solid var(--border)}
.product-body{padding:1.25rem;flex:1;display:flex;flex-direction:column}
.product-name{font-family:'Syne',sans-serif;font-weight:600;font-size:.95rem;margin-bottom:6px}
.product-desc{color:var(--muted);font-size:.82rem;flex:1;margin-bottom:1rem}
.product-footer{display:flex;align-items:center;justify-content:space-between}
.product-price{font-size:1.05rem;font-weight:600;color:var(--accent2);font-family:'DM Mono',monospace}
.search-row{display:flex;gap:1rem;margin-bottom:2rem;flex-wrap:wrap}
.search-row .form-control{flex:1;min-width:200px}
</style>
@stack('styles')
</head>
<body>

<nav class="nav">
  <a href="{{ route('home') }}" class="nav-brand">🛡️ Secure<span>Shop</span></a>
  <div class="nav-links">
    <a href="{{ route('products.index') }}">Shop</a>
    @auth
      <a href="{{ route('cart.index') }}">Cart
        @php $cartCount = collect(session('cart',[])) ->sum('qty') @endphp
        @if($cartCount > 0) <span style="background:var(--danger);color:#fff;border-radius:50%;width:18px;height:18px;font-size:.65rem;font-weight:700;display:inline-flex;align-items:center;justify-content:center;margin-left:3px">{{ $cartCount }}</span> @endif
      </a>
      <a href="{{ route('orders.index') }}">Orders</a>
      <a href="{{ route('profile.show') }}">Profile</a>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" style="color:var(--warning)">Admin <span class="badge-admin">ADMIN</span></a>
      @endif
      <div class="nav-sep"></div>
      <div class="user-chip"><div class="avatar">{{ Auth::user()->name[0] }}</div><span>{{ Auth::user()->name }}</span></div>
      <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit" class="btn-outline btn btn-sm">Logout</button>
      </form>
    @else
      <div class="nav-sep"></div>
      <a href="{{ route('login') }}">Login</a>
      <a href="{{ route('register') }}" class="nav-pill">Register</a>
    @endauth
  </div>
</nav>

<main>
  <div @yield('container-class','class="container"')>
    @if(session('success')) <div class="alert alert-success">✓ {{ session('success') }}</div> @endif
    @if(session('error'))   <div class="alert alert-error">✗ {{ session('error') }}</div> @endif
    @if($errors->any())
      <div class="alert alert-error">
        @foreach($errors->all() as $e) <div>✗ {{ $e }}</div> @endforeach
      </div>
    @endif
    @yield('content')
  </div>
</main>

<footer>
  <p>SecureShop &copy; {{ date('Y') }} — <code>IKB21503</code> Secure Software Development · UniKL MIIT</p>
  <p style="margin-top:4px;color:#4a5080">OWASP Top 10 Compliant · Laravel 11 · MySQL · bcrypt · CSRF · RBAC · Audit Logging</p>
</footer>

@stack('scripts')
</body>
</html>
