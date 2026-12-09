@extends('layouts.public')
@section('title','Home')
@section('content')
@php($fallback = collect([['t'=>'Engineered for Flow. Built for Reliability.','s'=>'Industrial valves for oil & gas, power, water and process industries.','i'=>'https://picsum.photos/seed/valve-a/1600/700']]))
<section class="slider" id="slider">
  @foreach(($slides->count() ? $slides->map(fn($x)=>['t'=>$x->title,'s'=>$x->subtitle,'i'=>$x->image_url,'l'=>$x->link]) : $fallback) as $sl)
  <div class="slide {{ $loop->first ? 'on' : '' }}" style="background-image:url('{{ $sl['i'] }}')"><div class="wrap">
    <span class="eyebrow">Industrial Valve Solutions</span><h1>{{ $sl['t'] }}</h1><p>{{ $sl['s'] }}</p>
    <p style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px"><a class="btn amber" href="{{ $sl['l'] ?? route('products') }}">Browse Products</a><a class="btn ghost" style="color:#fff;border-color:#fff" href="{{ route('contact') }}">Request a Quote</a></p>
  </div></div>
  @endforeach
  <div class="dots">@foreach($slides->count() ? $slides : $fallback as $d)<i class="{{ $loop->first ? 'on' : '' }}"></i>@endforeach</div>
</section>
<script>
(()=>{const s=[...document.querySelectorAll('#slider .slide')],d=[...document.querySelectorAll('#slider .dots i')];let i=0;
 const go=n=>{s[i].classList.remove('on');d[i]?.classList.remove('on');i=(n+s.length)%s.length;s[i].classList.add('on');d[i]?.classList.add('on')};
 d.forEach((x,n)=>x.onclick=()=>go(n));if(s.length>1)setInterval(()=>go(i+1),2000)})();
</script>
<div class="wrap"><div class="stats">
  @foreach([['25+','Years experience'],['500+','Clients served'],['6','Valve categories'],['24/7','Support']] as [$n,$l])<div class="stat"><b>{{ $n }}</b><span class="mute">{{ $l }}</span></div>@endforeach
</div><p class="mute center" style="font-size:.8rem">Sample figures — replace with verified company data.</p></div>

<section class="sec"><div class="wrap">
  <div class="center"><span class="eyebrow">Product range</span><h2>Valves for every application</h2></div>
  <div class="grid g3" style="margin-top:32px">
  @foreach(\App\Support\Demo::categories() as $c)
    <a class="card hover" href="{{ route('products',['cat'=>$c]) }}"><div class="icon-box">⚙</div><h3>{{ $c }}</h3><p class="mute">Explore specifications and request pricing.</p><span>View range →</span></a>
  @endforeach
  </div>
</div></section>

<section class="sec alt"><div class="wrap">
  <div class="center"><span class="eyebrow">Why Jetflo</span><h2>Built on quality and trust</h2></div>
  <div class="grid g4" style="margin-top:32px">
  @foreach([['✔','Quality tested','Every valve passes inspection before dispatch.'],['⚡','Fast delivery','Reliable lead times and tracking.'],['🛠','Engineering support','Expert help in selecting the right valve.'],['🔒','Secure ordering','Safe payments and order tracking.']] as [$i,$t,$d])
    <div class="card"><div class="icon-box">{{ $i }}</div><h3 style="font-size:1.1rem">{{ $t }}</h3><p class="mute">{{ $d }}</p></div>
  @endforeach
  </div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="center"><span class="eyebrow">Featured valves</span><h2>Our popular valves</h2></div>
  <div style="display:grid;gap:22px;margin-top:30px">
  @foreach(array_slice(\App\Support\Demo::products(),0,3) as $p)
    <div class="card valve-feature"><a href="{{ route('products.show',$p['slug']) }}"><div class="pimg">@if($p['image'])<img src="{{ str_starts_with($p['image'],'http') ? $p['image'] : asset(ltrim($p['image'],'/')) }}" alt="{{ $p['name'] }}" style="width:100%;height:100%">@endif</div></a>
      <div><span class="tag">{{ $p['cat'] }}</span><h2 style="margin:8px 0">{{ $p['name'] }}</h2><p class="mute">{{ $p['desc'] }}</p>
      <p><b>Material:</b> {{ $p['material'] }}<br><b>Pressure class:</b> {{ $p['pressure_rating'] }}</p>
      <p style="display:flex;gap:10px;flex-wrap:wrap;align-items:center"><span class="price">₹{{ number_format($p['price']) }}</span><a class="btn ghost sm" href="{{ route('products.show',$p['slug']) }}">View details</a><button class="btn sm" data-add='@json(['slug'=>$p['slug'],'name'=>$p['name'],'price'=>$p['price']])'>Add to cart</button></p></div></div>
  @endforeach</div>
  <p class="center" style="margin-top:22px"><a class="btn ghost" href="{{ route('products') }}">View all products</a></p>
</div></section>

<section class="sec alt"><div class="wrap center">
  <span class="eyebrow">Industries served</span><h2>Trusted across sectors</h2>
  <p style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">@foreach(['Oil & Gas','Power','Water Treatment','Chemical','Pharma','Marine','Steel'] as $i)<span class="tag" style="padding:8px 16px">{{ $i }}</span>@endforeach</p>
</div></section>

@if(!empty($partners) && $partners->count())
<section class="sec alt"><div class="wrap"><div class="center"><span class="eyebrow">Our clients</span><h2>Trusted by leading companies</h2></div>
  <div class="clients" style="margin-top:28px">@foreach($partners as $pt)<a class="logo-box" @if($pt->link) href="{{ $pt->link }}" target="_blank" rel="noopener" @endif title="{{ $pt->name }}"><img src="{{ $pt->logo_url }}" alt="{{ $pt->name ?: 'Client logo' }}" loading="lazy" onerror="this.closest('.logo-box').style.display='none'"></a>@endforeach</div></div></section>
@endif

<section class="sec"><div class="wrap"><div class="cta"><h2>Need a custom quotation?</h2><p style="color:#cbd9ec">Tell us your requirement and our team will respond with pricing and technical guidance.</p><a class="btn amber" href="{{ route('contact') }}">Request a Quote</a></div></div></section>
@endsection
