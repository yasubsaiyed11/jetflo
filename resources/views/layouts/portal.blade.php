@php($u = session('user'))
@php($icons = ['grid'=>'<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>','box'=>'<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>','mail'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>','cog'=>'<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>','wrench'=>'<path d="M14 6a4 4 0 015 5l-9 9a2 2 0 01-3-3l9-9z"/>','bell'=>'<path d="M6 8a6 6 0 0112 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 004 0"/>','chart'=>'<path d="M4 20V4M4 20h16M8 16v-5M13 16V8M18 16v-3"/>','users'=>'<circle cx="9" cy="8" r="3"/><path d="M3 20c0-4 3-6 6-6s6 2 6 6M17 11a3 3 0 100-6M21 20c0-3-2-5-4-5"/>','lock'=>'<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/>','list'=>'<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>'])
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') — Jetflo Portal</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&family=Zilla+Slab:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head><body>
@if(session('ok'))<div class="toast">{{ session('ok') }}</div>@endif
@if(session('err'))<div class="toast err">{{ session('err') }}</div>@endif
<div class="shell">
  <aside class="side" id="side">
    <a class="logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Jetflo Engineers"></a>
    <small>{{ ucwords(str_replace('_',' ',$u['role'])) }} menu</small>
    @foreach(\App\Support\Demo::nav($u['role']) as $n)
      @php($params = isset($n[3]) ? [($n[4] ?? 'page')=>$n[3]] : [])
      @php($active = url()->current() === route($n[1], $params))
      <a href="{{ route($n[1], $params) }}" class="{{ $active ? 'on' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$n[2]] !!}</svg>{{ $n[0] }}</a>
    @endforeach
    <small>Website</small><a href="{{ route('home') }}">← View public site</a>
  </aside>
  <div class="main">
    <div class="bar">
      <div class="iconbtn burger" data-toggle="#side">☰</div>
      <input type="search" placeholder="Search assets, alerts, enquiries…">
      <div class="sp"></div>
      <a class="iconbtn" href="{{ $u['role']==='engineer' ? route('engineer.page',['page'=>'alerts']) : route('admin.page',['page'=>'alerts']) }}" title="Alerts"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">{!! $icons['bell'] !!}</svg></a>
      @include('layouts._user')
    </div>
    <div class="content">@yield('content')</div>
  </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
</body></html>
