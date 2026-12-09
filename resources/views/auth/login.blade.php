@extends('layouts.public')
@section('title','Login')
@section('content')
<div class="auth"><div class="card">
  <h2>{{ $role==='admin' ? 'Admin sign in' : ($role==='engineer' ? 'Engineer sign in' : 'Welcome back') }}</h2>
  <p class="mute">Sign in to continue.</p>@error('email')<p style="color:var(--bad)">{{ $message }}</p>@enderror
  <form method="POST" action="{{ route('login.post') }}">@csrf
    <div class="f"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
    <div class="f"><label>Password</label><input type="password" name="password" required></div>
    <label style="display:flex;gap:8px;font-weight:500"><input type="checkbox" name="remember" value="1" style="width:auto"> Remember me</label>
        <button class="btn block">Sign in</button>
  </form>
  @if($role==='purchaser')<p class="center mute" style="margin-top:16px">New customer? <a href="{{ route('register') }}">Create account</a></p>@endif
</div></div>
@endsection
