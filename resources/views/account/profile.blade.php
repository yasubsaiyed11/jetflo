@extends('layouts.public')
@section('title','My Profile')
@section('content')
@php($u = session('user'))@php($me = auth()->user())
<div class="pagehead"><div class="wrap" style="display:flex;gap:18px;align-items:center"><div class="avatar" style="width:64px;height:64px;font-size:1.6rem">{{ strtoupper(substr($u['name'],0,1)) }}</div><div><h1>{{ $u['name'] }}</h1><p>{{ $u['email'] }}</p></div></div></div>
<section class="sec"><div class="wrap">
  <div class="tabs"><a class="on" href="#profile">Profile details</a><a href="#account">Account details</a><a href="{{ route('account.orders') }}">Orders</a></div>
  <div class="grid g2" style="align-items:start">
    <div class="card" id="profile"><h3>Profile details</h3><form>
      <div class="row"><div class="f"><label>Full name</label><input value="{{ $me->name }}"></div><div class="f"><label>Phone</label><input value="{{ $me->phone }}"></div></div>
      <div class="f"><label>Company</label><input value="{{ $me->company }}"></div><div class="f"><label>Shipping address</label><textarea rows="3">{{ $me->address }}</textarea></div><button type="button" class="btn">Save profile</button></form></div>
    <div class="card" id="account"><h3>Account details</h3><form>
      <div class="f"><label>Email</label><input value="{{ $u['email'] }}"></div>
      <div class="f"><label>Current password</label><input type="password"></div>
      <div class="row"><div class="f"><label>New password</label><input type="password"></div><div class="f"><label>Confirm</label><input type="password"></div></div>
      <button type="button" class="btn">Update account</button></form></div>
  </div>
</div></section>
@endsection
