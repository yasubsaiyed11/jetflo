@extends('layouts.public')
@section('title',$p['name'])
@section('content')
<section class="sec"><div class="wrap">
  <p class="mute"><a href="{{ route('products') }}">Products</a> / {{ $p['cat'] }}</p>
  <div class="grid g2" style="align-items:start">
    <div class="card"><div class="pimg" style="aspect-ratio:1">@if($p['image'])<img src="{{ str_starts_with($p['image'],'http') ? $p['image'] : asset(ltrim($p['image'],'/')) }}" alt="{{ $p['name'] }}" style="width:100%;height:100%;object-fit:cover">@endif</div></div>
    <div>
      <span class="tag">{{ $p['cat'] }}</span><h1 style="font-size:2rem;margin-top:10px">{{ $p['name'] }}</h1>
      <p class="price" style="font-size:1.6rem">₹{{ number_format($p['price']) }} <span class="mute" style="font-size:.85rem;font-weight:500">(excl. GST)</span></p>
      <p class="mute" style="font-size:.85rem;margin-top:-10px">₹{{ number_format($p['price'] * (1 + $p['gst_rate']/100)) }} incl. GST @ {{ rtrim(rtrim(number_format($p['gst_rate'],2),'0'),'.') }}%</p>
      <p class="mute">{{ $p['desc'] }}</p>
      <p style="display:flex;gap:12px;flex-wrap:wrap"><button class="btn" data-add='@json(['slug'=>$p['slug'],'name'=>$p['name'],'price'=>$p['price']])'>Add to cart</button><a class="btn amber" href="#enquire">Enquire Now</a></p>
      <div class="card" style="margin-top:20px"><h3>Specifications</h3><div class="scroll"><table class="tbl">
        @foreach(['Material'=>'material','Size range'=>'size_range','Pressure rating'=>'pressure_rating','Connection type'=>'connection_type','Applications'=>'applications'] as $s=>$k)<tr><td><b>{{ $s }}</b></td><td class="mute">{{ $p[$k] ?: 'To be provided' }}</td></tr>@endforeach
      </table></div></div>
    </div>
  </div>

  @if($p['usage'] || $p['install'])
  <div class="card" style="margin-top:32px">
    <div class="eyebrow">New to valves?</div>
    <h2 style="margin-top:4px">What is a {{ $p['name'] }} for, and where does it go?</h2>
    <div class="grid g2" style="align-items:start;margin-top:10px">
      <div>
        @if($p['usage'])<h3 style="font-size:1.05rem">What it's used for</h3><p class="mute">{{ $p['usage'] }}</p>@endif
        @if($p['install'])<h3 style="font-size:1.05rem;margin-top:16px">Where / how it's installed</h3><p class="mute">{{ $p['install'] }}</p>@endif
        <p class="mute" style="font-size:.85rem">Not sure which option fits your pipeline? <a href="{{ route('contact') }}">Ask our team</a> — no valve knowledge required.</p>
      </div>
      <div class="pimg" style="aspect-ratio:4/3;margin:0">@if($p['install_image'])<img src="{{ str_starts_with($p['install_image'],'http') ? $p['install_image'] : asset(ltrim($p['install_image'],'/')) }}" alt="{{ $p['name'] }} installation" style="width:100%;height:100%;object-fit:cover">@elseif($p['image'])<img src="{{ str_starts_with($p['image'],'http') ? $p['image'] : asset(ltrim($p['image'],'/')) }}" alt="{{ $p['name'] }}" style="width:100%;height:100%;object-fit:cover">@endif</div>
    </div>
  </div>
  @endif

  <div class="card" id="enquire" style="margin-top:40px;max-width:760px"><h2>Enquire about this product</h2>
    <form method="POST" action="{{ route('enquiries.store') }}">@csrf @if($errors->any())<p style="color:var(--bad)">{{ $errors->first() }}</p>@endif
      <input type="hidden" name="product" value="{{ $p['name'] }}">
      <div class="row"><div class="f"><label>Name</label><input name="name" required></div><div class="f"><label>Company</label><input name="company"></div></div>
      <div class="row"><div class="f"><label>Email</label><input type="email" name="email" required></div><div class="f"><label>Phone</label><input name="phone"></div></div>
      <div class="row"><div class="f"><label>Product</label><input value="{{ $p['name'] }}" disabled></div><div class="f"><label>Quantity</label><input type="number" name="quantity" min="1" value="1"></div></div>
      <div class="f"><label>Requirement / message</label><textarea name="message" rows="4"></textarea></div>
      <button class="btn">Submit enquiry</button>
    </form></div>
</div></section>
<div class="popup" id="pop" style="display:none"><span class="x" onclick="pop.remove()">×</span>
  <b style="color:var(--navy)">📧 Email me this valve's details</b>
  <p class="mute" style="font-size:.88rem;margin:6px 0 10px">Get full specifications and pricing (with and without GST) for {{ $p['name'] }} in your inbox.</p>
  <form method="POST" action="{{ route('products.email',$p['slug']) }}">@csrf
    @guest<input type="email" name="email" placeholder="your@email.com" required style="margin-bottom:8px">@endguest
    <input type="text" name="gst_number" placeholder="Your GSTIN (optional, for a GST invoice)" style="margin-bottom:8px">
    <button class="btn amber sm block">Send details to {{ auth()->check() ? auth()->user()->email : 'my email' }}</button></form></div>
<script>setTimeout(()=>{const p=document.getElementById('pop');if(p)p.style.display='block'},1500)</script>
@endsection
