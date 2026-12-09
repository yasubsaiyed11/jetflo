<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Receipt {{ $o->number }}</title><link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&family=Zilla+Slab:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}"></head><body>
<div class="receipt">
  <div class="noprint" style="display:flex;gap:10px;justify-content:flex-end;margin-bottom:16px"><a class="btn ghost sm" href="{{ route('account.orders.show',$o) }}">← Back</a><button class="btn sm" onclick="print()">Print / Save as PDF</button></div>
  <img src="{{ asset('images/logo.png') }}" alt="Jetflo Engineers" style="height:54px;width:auto;display:block;margin-bottom:8px"><p class="mute" style="margin:0">{{ config('jetflo.address') }} · {{ config('jetflo.email') }} · {{ config('jetflo.phone') }}</p><hr style="border:0;border-top:1px solid var(--line);margin:20px 0">
  <h2>PAYMENT RECEIPT</h2>
  <div class="row"><div><b>Receipt for order</b><br>#{{ $o->number }}<br><span class="mute">Paid {{ $o->paid_at?->format('d M Y, H:i') }}</span></div><div><b>Billed to</b><br>{{ $o->ship_name }}<br>{{ $o->user->company }}<br>{{ $o->ship_address }} {{ $o->ship_city }} {{ $o->ship_pin }}@if($o->gst)<br>GST: {{ $o->gst }}@endif</div></div>
  <table class="tbl" style="margin:20px 0"><thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Amount</th></tr></thead><tbody>
  @foreach($o->items as $i)<tr><td>{{ $i->name }}</td><td>₹{{ number_format($i->price) }}</td><td>{{ $i->qty }}</td><td>₹{{ number_format($i->price*$i->qty) }}</td></tr>@endforeach
  <tr><td colspan="3" style="text-align:right"><b>Total paid</b></td><td><b>₹{{ number_format($o->total) }}</b></td></tr></tbody></table>
  <p class="mute">Payment method: {{ strtoupper($o->payment_method) }} · Reference: {{ $o->payment_ref }}</p><p class="mute" style="font-size:.8rem">This is a computer-generated receipt.</p>
</div></body></html>
