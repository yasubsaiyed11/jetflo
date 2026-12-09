@extends('layouts.public')
@section('title','Products')
@section('content')
<div class="pagehead"><div class="wrap"><h1>Products</h1><p>Search and filter our valve catalogue</p></div></div>
<section class="sec"><div class="wrap">
  <form class="card" style="display:grid;grid-template-columns:2fr 1fr auto;gap:12px;margin-bottom:28px">
    <input name="q" value="{{ request('q') }}" placeholder="Search products…">
    <select name="cat"><option value="">All categories</option>@foreach(\App\Support\Demo::categories() as $c)<option @selected(request('cat')===$c)>{{ $c }}</option>@endforeach</select>
    <button class="btn">Filter</button>
  </form>
  <div class="grid g4">@forelse($items as $p)@include('frontend._card',['p'=>$p])@empty<p class="mute">No products found.</p>@endforelse</div>
</div></section>
@endsection
