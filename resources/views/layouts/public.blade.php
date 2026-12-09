<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Jetflo Valve Engineering') — Industrial Valve Solutions</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&family=Zilla+Slab:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head><body>
@if(session('ok'))<div class="toast">{{ session('ok') }}</div>@endif
@if(session('err'))<div class="toast err">{{ session('err') }}</div>@endif
@if(!empty($ticker))<div class="ticker"><div class="ticker-track">@foreach([1,2] as $_)@foreach($ticker as $t)@if($t['link'])<a href="{{ $t['link'] }}">{{ $t['text'] }}</a>@else<span>{{ $t['text'] }}</span>@endif @endforeach @endforeach</div></div>@endif
<header class="top"><div class="wrap">
  <a class="logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Jetflo Engineers"></a>
  <nav class="menu" id="menu">
    @foreach([['home','Home'],['about','About'],['products','Products'],['gallery','Gallery'],['facilities','Facilities'],['certificates','Certificates'],['contact','Contact']] as [$r,$l])
      <a href="{{ route($r) }}" class="{{ request()->routeIs($r) ? 'on' : '' }}">{{ $l }}</a>
    @endforeach
  </nav>
  <div class="tools">
    <a class="iconbtn" href="{{ route('cart') }}" title="Cart"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 4h2l2.4 11h10.2L20 7H6"/><circle cx="9" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg><span class="badge-n cart-n" style="display:none">0</span></a>
    @include('layouts._user')
    <div class="iconbtn burger" data-toggle="#menu">☰</div>
  </div>
</div></header>
<main>@yield('content')</main>
<footer class="foot"><div class="wrap">
  <div class="grid g4">
    <div><a class="logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Jetflo Engineers"></a><p>Industrial valve solutions — engineered for flow, built for reliability.</p></div>
    <div><h4>Company</h4><a href="{{ route('about') }}">About</a><a href="{{ route('facilities') }}">Facilities</a><a href="{{ route('gallery') }}">Gallery</a></div>
    <div><h4>Products</h4>@foreach(array_slice(\App\Support\Demo::categories(),0,4) as $c)<a href="{{ route('products',['cat'=>$c]) }}">{{ $c }}</a>@endforeach</div>
    <div><h4>Contact</h4><a href="mailto:{{ config('jetflo.email') }}">{{ config('jetflo.email') }}</a><a>{{ config('jetflo.phone') }}</a><a>{{ config('jetflo.address') }}</a></div>
  </div>
  <div class="bot">© {{ date('Y') }} Jetflo Valve Engineering. All rights reserved.</div>
</div></footer>
<script src="{{ asset('js/app.js') }}"></script>
</body></html>
