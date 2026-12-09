@extends('layouts.public')
@section('title','Cart')
@section('content')
<div class="pagehead"><div class="wrap"><h1>Shopping Cart</h1></div></div>
<section class="sec"><div class="wrap grid" style="grid-template-columns:2fr 1fr;align-items:start">
  <div class="card scroll"><table class="tbl"><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr></thead><tbody id="cart-items"></tbody></table></div>
  <div class="card"><h3>Order summary</h3><div style="display:flex;justify-content:space-between"><span>Subtotal</span><b class="cart-total">₹0</b></div><p class="mute" style="font-size:.85rem">Taxes and shipping calculated at checkout.</p>
    <a class="btn block" href="{{ session('user') ? route('checkout') : route('login') }}">Proceed to checkout</a>
    <a class="btn ghost block" style="margin-top:10px" href="{{ route('products') }}">Continue shopping</a></div>
</div></section>
@endsection
