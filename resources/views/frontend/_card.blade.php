<div class="card hover">
  <a href="{{ route('products.show',$p['slug']) }}"><div class="pimg">@if(!empty($p['image']))<img src="{{ str_starts_with($p['image'],'http') ? $p['image'] : asset(ltrim($p['image'],'/')) }}" alt="{{ $p['name'] }}" loading="lazy" style="width:100%;height:100%;object-fit:cover">@else Product image @endif</div></a>
  <span class="tag">{{ $p['cat'] }}</span>
  <h3 style="font-size:1.05rem;margin:8px 0 4px"><a href="{{ route('products.show',$p['slug']) }}" style="color:inherit">{{ $p['name'] }}</a></h3>
  <p class="mute" style="font-size:.88rem;margin:0 0 10px">{{ $p['desc'] }}</p>
  <div style="display:flex;justify-content:space-between;align-items:center"><span class="price">₹{{ number_format($p['price']) }}</span>
  <button class="btn sm" data-add='@json(['slug'=>$p['slug'],'name'=>$p['name'],'price'=>$p['price']])'>Add to cart</button></div>
</div>
