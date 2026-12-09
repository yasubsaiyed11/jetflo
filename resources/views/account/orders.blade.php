@extends('layouts.public')
@section('title','My Orders')
@section('content')
<div class="pagehead"><div class="wrap"><h1>My Orders</h1><p>Track your purchases</p></div></div>
<section class="sec"><div class="wrap"><div class="card scroll"><table class="tbl"><thead><tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($orders as $o)<tr><td><a href="{{ route('account.orders.show',$o) }}">#{{ $o->number }}</a></td><td>{{ $o->created_at->format('d M Y') }}</td><td>{{ $o->items_count }}</td><td>₹{{ number_format($o->total) }}</td>
<td><span class="b {{ $o->payment_status==='Paid'?'ok':'warn' }}">{{ $o->payment_status }}</span></td><td><span class="b info">{{ $o->status }}</span></td><td class="actions"><a class="btn ghost sm" href="{{ route('account.orders.show',$o) }}">Details</a>@if($o->payment_status==='Paid')<a class="btn sm" href="{{ route('account.orders.receipt',$o) }}">Receipt</a>@endif</td></tr>
@empty<tr><td colspan="7" class="center mute" style="padding:40px">No orders yet. <a href="{{ route('products') }}">Browse products</a></td></tr>@endforelse
</tbody></table></div>@if(session('clear_cart'))<script>localStorage.removeItem('cart')</script>@endif</div></section>
@endsection
