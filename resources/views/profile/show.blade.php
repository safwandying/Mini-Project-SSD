@extends('layouts.app')
@section('title','My Profile')
@section('content')
<div style="max-width:760px;margin:0 auto">
  <div class="page-hdr"><div><h1>My Profile</h1><p>Manage your account</p></div></div>
  <div class="grid grid-2" style="margin-bottom:1.5rem">
    <div class="card">
      <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
        <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;font-size:1.3rem;font-weight:800;color:#fff;font-family:'Syne',sans-serif">{{ $user->name[0] }}</div>
        <div>
          <div style="font-weight:600">{{ $user->name }}</div>
          <div style="color:var(--muted);font-size:.85rem">{{ $user->email }}</div>
          <span class="tag {{ $user->isAdmin()?'tag-warning':'tag-accent' }}" style="margin-top:4px">{{ $user->role }}</span>
        </div>
      </div>
      <form method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PUT')
        <div class="form-group">
          <label class="form-label">Full name</label>
          <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required maxlength="100">
          @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Email (read-only)</label>
          <input type="text" class="form-control" value="{{ $user->email }}" disabled style="opacity:.5;cursor:not-allowed">
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </form>
    </div>
    <div class="card">
      <div style="font-weight:600;margin-bottom:1.25rem">Change Password</div>
      <form method="POST" action="{{ route('profile.password') }}">
        @csrf @method('PUT')
        <div class="form-group">
          <label class="form-label">Current password</label>
          <input type="password" name="current_password" class="form-control" required>
          @error('current_password')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">New password</label>
          <input type="password" name="password" class="form-control" required minlength="8">
          <div class="form-hint">Min 8 chars · upper · lower · number · special char</div>
          @error('password')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Confirm new password</label>
          <input type="password" name="password_confirmation" class="form-control" required minlength="8">
        </div>
        <button type="submit" class="btn btn-outline">Change Password</button>
        <p style="font-size:.75rem;color:var(--muted);margin-top:8px">You will be logged out after changing password.</p>
      </form>
    </div>
  </div>
  <div class="card">
    <div style="font-weight:600;margin-bottom:1rem">Recent Activity</div>
    @forelse($recentActivity as $log)
      @php $c=['login_success'=>'success','login_failed'=>'danger','login_rate_limited'=>'warning','unauthorized_access'=>'danger'][$log->event]??'info' @endphp
      <div class="log-row">
        <div class="log-dot" style="background:{{ $c==='success'?'var(--success)':($c==='danger'?'var(--danger)':($c==='warning'?'var(--warning)':'#38bdf8')) }}"></div>
        <div style="flex:1"><span class="tag tag-{{ $c }}" style="font-size:.7rem">{{ $log->event }}</span><span style="color:var(--muted);font-size:.82rem;margin-left:8px">{{ $log->description }}</span></div>
        <div style="font-size:.75rem;color:var(--muted);white-space:nowrap">{{ $log->created_at->diffForHumans() }}</div>
      </div>
    @empty
      <p style="color:var(--muted)">No activity yet.</p>
    @endforelse
  </div>
</div>
@endsection
