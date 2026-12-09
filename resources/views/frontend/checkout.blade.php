@extends('layouts.public')
@section('title','Checkout')
@section('content')
<div class="pagehead"><div class="wrap"><h1>Checkout</h1></div></div>
<section class="sec"><div class="wrap"><form method="POST" action="{{ route('checkout.place') }}" class="grid" style="grid-template-columns:2fr 1fr;align-items:start">@csrf<input type="hidden" name="cart" id="cart-json">
  <div class="grid">
    <div class="card"><h3>Shipping details</h3>
      <div class="row"><div class="f"><label>Full name</label><input name="ship_name" value="{{ session('user.name') }}" required></div><div class="f"><label>Phone</label><input name="ship_phone" required></div></div>
      <div class="f"><label>Address</label><textarea name="ship_address" rows="2" required></textarea></div>
      <div class="row"><div class="f"><label>City</label><input name="ship_city"></div><div class="f"><label>PIN code</label><input name="ship_pin"></div></div>
      <div class="f"><label>GST number (optional)</label><input name="gst"></div></div>
    <div class="card"><h3>Payment method</h3>
      <div class="pay" style="margin-bottom:16px">
        <label><input type="radio" name="pay" value="card" checked> Credit / Debit card</label><label><input type="radio" name="pay" value="upi"> UPI</label>
        <label><input type="radio" name="pay" value="net"> Net banking</label><label><input type="radio" name="pay" value="bank"> Bank transfer / PO</label></div>
      <div data-pp="card"><div class="f"><label>Card number</label><input placeholder="•••• •••• •••• ••••"></div><div class="row"><div class="f"><label>Expiry</label><input placeholder="MM/YY"></div><div class="f"><label>CVV</label><input placeholder="•••"></div></div></div>
      <div data-pp="upi" style="display:none"><div class="f"><label>UPI ID</label><input placeholder="name@bank"></div></div>
      <div data-pp="net" style="display:none"><div class="f"><label>Select bank</label><select><option>Choose bank</option></select></div></div>
      <div data-pp="bank" style="display:none"><p class="mute">Bank details will be emailed after you place the order.</p></div>
      <p class="mute" style="font-size:.8rem">Payment gateway integration happens in the backend phase.</p></div>
  </div>
  <div class="card"><h3>Order summary</h3><div id="co-lines"></div><hr style="border:0;border-top:1px solid var(--line)"><div style="display:flex;justify-content:space-between;padding:10px 0"><b>Total</b><b class="cart-total">₹0</b></div>@if(session('err')||$errors->any())<p style="color:var(--bad)">{{ session('err') ?? $errors->first() }}</p>@endif<button class="btn amber block" onclick="document.getElementById('cart-json').value=localStorage.getItem('cart')||'[]'">Place order</button></div>
</form></div></section>
@endsection
