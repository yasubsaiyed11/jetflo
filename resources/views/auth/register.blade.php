@extends('layouts.public')
@section('title','Register')
@section('content')
<div class="auth"><div class="card">
  <h2>Create your account</h2><p class="mute">Order online and track your purchases.</p>
  @if($errors->any())<p style="color:var(--bad)">{{ $errors->first() }}</p>@endif
  <form method="POST" action="{{ route('register.post') }}">@csrf
    <div class="f"><label>Full name</label><input name="name" value="{{ old('name') }}" required></div><div class="f"><label>Company</label><input name="company" value="{{ old('company') }}"></div>
    <div class="f"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
    <div class="row"><div class="f"><label>Password</label><input type="password" name="password" required></div><div class="f"><label>Confirm</label><input type="password" name="password_confirmation" required></div></div>
    <button class="btn block">Create account</button></form>
  <p class="center mute" style="margin-top:16px">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</div></div>
@endsection
