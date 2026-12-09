@extends('layouts.public')
@section('title','Order '.$o->number)
@section('content')
<div class="pagehead"><div class="wrap"><h1>Order #{{ $o->number }}</h1><p>Placed {{ $o->created_at->format('d M Y, H:i') }}</p></div></div>
<section class="sec"><div class="wrap grid" style="grid-template-columns:2fr 1fr;align-items:start">
  <div class="card scroll"><h3>Items</h3><table class="tbl"><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead><tbody>
  @foreach($o->items as $i)<tr><td>{{ $i->name }}</td><td>₹{{ number_format($i->price) }}</td><td>{{ $i->qty }}</td><td>₹{{ number_format($i->price*$i->qty) }}</td></tr>@endforeach
  <tr><td colspan="3" style="text-align:right"><b>Total</b></td><td><b>₹{{ number_format($o->total) }}</b></td></tr></tbody></table>
  <h3 style="margin-top:20px">Shipping</h3><p class="mute">{{ $o->ship_name }} · {{ $o->ship_phone }}<br>{{ $o->ship_address }} {{ $o->ship_city }} {{ $o->ship_pin }}</p></div>
  <div class="card"><h3>Payment</h3>
    <p>Status: <span class="b {{ $o->payment_status==='Paid'?'ok':'warn' }}">{{ $o->payment_status }}</span> <span class="b info">{{ $o->status }}</span></p>
    <p class="mute" style="font-size:.9rem">Method: {{ strtoupper($o->payment_method) }}@if($o->payment_status==='Paid')<br>Ref: {{ $o->payment_ref }}<br>Paid: {{ $o->paid_at?->format('d M Y H:i') }}@endif</p>
    @if($o->payment_status==='Paid')
      <a class="btn amber block" href="{{ route('account.orders.receipt',$o) }}">View payment receipt</a>
    @elseif($o->payment_method==='bank')
      <p class="mute">Pay by bank transfer, quoting order {{ $o->number }}:<br><b>{{ config('jetflo.bank_details') }}</b><br>Your receipt is issued once we confirm the payment.</p>
    @else
      <button class="btn amber block" id="pay">Pay ₹{{ number_format($o->total) }} securely</button>
      <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
      <script>
      const csrf=document.querySelector('meta[name=csrf-token]').content;
      document.getElementById('pay').onclick=async()=>{
        const r=await fetch('{{ route('account.orders.pay',$o) }}',{method:'POST',headers:{'X-CSRF-TOKEN':csrf,'Accept':'application/json'}});const d=await r.json();
        if(!r.ok){alert(d.message||'Payment unavailable');return}
        new Razorpay({key:d.key,amount:d.amount,currency:'INR',order_id:d.order_id,name:'{{ config('jetflo.name') }}',description:'Order {{ $o->number }}',prefill:{name:d.name,email:d.email,contact:d.contact},
          handler:async resp=>{const v=await fetch('{{ route('account.orders.verify',$o) }}',{method:'POST',headers:{'X-CSRF-TOKEN':csrf,'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(resp)});v.ok?location.reload():alert('Payment verification failed. Contact support.')}}).open()}
      </script>
    @endif
    <a class="btn ghost block" style="margin-top:10px" href="{{ route('account.orders') }}">← All orders</a></div>
</div>@if(session('clear_cart'))<script>localStorage.removeItem('cart')</script>@endif</section>
@endsection
