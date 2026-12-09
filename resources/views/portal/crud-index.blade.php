@extends('layouts.portal')
@section('title',$c['title'])
@section('content')
@if(session('err'))<div class="demo" style="background:#fee2e2;border-color:#fca5a5;color:#991b1b">{{ session('err') }}</div>@endif
<div class="ph"><h1>{{ $c['title'] }}</h1>@if(empty($c['no_create']))<a class="btn sm" href="{{ route('admin.crud.create',$res) }}">+ Add new</a>@endif</div>
<div class="card scroll"><table class="tbl"><thead><tr>@foreach($c['columns'] as $l=>$k)<th>{{ $l }}</th>@endforeach<th style="width:170px"></th></tr></thead><tbody>
@forelse($rows as $row)<tr>@foreach($c['columns'] as $k)@php($v = data_get($row,$k))<td>@if(str_starts_with($k,'is_'))<span class="b {{ $v?'ok':'' }}">{{ $v?'Yes':'No' }}</span>@else{{ \Illuminate\Support\Str::limit((string)($v instanceof \Carbon\CarbonInterface ? $v->format('d M Y') : $v),48) ?: '—' }}@endif</td>@endforeach
<td class="actions">
@if($res==='orders' && $row->payment_status==='Paid')
  @if(\App\Models\Asset::where('order_id',$row->id)->exists())<span class="b ok">Delivered ✓</span>
  @else<form method="POST" action="{{ route('admin.orders.deliverValves',$row) }}" onsubmit="return confirm('Tag this order\'s valves as delivered? They will appear in the customer\'s My Valves page.')">@csrf<button class="btn amber sm">Deliver valves</button></form>@endif
@endif
<a class="btn ghost sm" href="{{ route('admin.crud.edit',[$res,$row->id]) }}">Edit</a>
<form method="POST" action="{{ route('admin.crud.destroy',[$res,$row->id]) }}" onsubmit="return confirm('Delete this record permanently?')">@csrf @method('DELETE')<button class="btn red sm">Delete</button></form></td></tr>
@empty<tr><td colspan="{{ count($c['columns'])+1 }}" class="center mute" style="padding:30px">No records yet.</td></tr>@endforelse</tbody></table>
<div style="display:flex;justify-content:space-between;margin-top:14px"><span>@if($rows->previousPageUrl())<a class="btn ghost sm" href="{{ $rows->previousPageUrl() }}">← Previous</a>@endif</span><span class="mute">Page {{ $rows->currentPage() }} of {{ $rows->lastPage() }}</span><span>@if($rows->nextPageUrl())<a class="btn ghost sm" href="{{ $rows->nextPageUrl() }}">Next →</a>@endif</span></div></div>
@endsection
