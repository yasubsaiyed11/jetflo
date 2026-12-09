@php($u = session('user'))
@if($u)
<div class="dd">
  <div class="avatar" data-toggle="dd" title="{{ $u['name'] }}">{{ strtoupper(substr($u['name'],0,1)) }}</div>
  <div class="dd-menu">
    <div class="dd-head"><b>{{ $u['name'] }}</b><small>{{ $u['email'] }}</small><br><span class="b info">{{ ucwords(str_replace('_',' ',$u['role'])) }}</span></div>
    @if($u['role'] !== 'purchaser')<a href="{{ \App\Support\Demo::home($u['role']) }}">Dashboard</a>@endif
    <a href="{{ route('account.profile') }}">My Profile</a>
    <a href="{{ route('account.profile') }}#account">Account Details</a>
    @if($u['role']==='purchaser')<a href="{{ route('account.orders') }}">My Orders &amp; Receipts</a><a href="{{ route('account.valves') }}">My Valves &amp; Alerts</a>@endif
    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" style="color:var(--bad)">Log out</button></form>
  </div>
</div>
@else
<a class="btn ghost sm" href="{{ route('login') }}">Login</a>
@endif
