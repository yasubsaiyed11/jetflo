@extends('layouts.portal')
@section('title',$title)
@section('content')
@php($u = session('user'))
@php($pre = $u['role']==='engineer' ? 'engineer' : 'admin')
<div class="ph"><h1>{{ $title }}</h1>
  @if($action)<a class="btn sm" href="{{ in_array($page,['alerts','maintenance']) && $pre==='admin' ? route("admin.$page.create") : '#' }}">+ {{ $action }}</a>@endif</div>
@if($pre==='engineer')<div class="demo">You only see assets assigned to you.</div>@endif
<div class="card"><div style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap"><input style="max-width:280px" placeholder="Search {{ strtolower($title) }}…"><select style="max-width:180px"><option>All statuses</option></select></div>
<div class="scroll"><table class="tbl"><thead><tr>@foreach($cols as $c)<th>{{ $c }}</th>@endforeach<th></th></tr></thead><tbody>
@foreach($rows as $r)<tr>@foreach($r as $i => $cell)
  <td>@if(preg_match('/Healthy|^Active|Published|Completed|Resolved|Paid|Shipped/',(string)$cell))<span class="b ok">{{ $cell }}</span>
  @elseif(preg_match('/Warning|Scheduled|Maintenance|Draft|Acknowledged|Quotation|Progress|Medium|open alerts/',(string)$cell) && $i>1)<span class="b warn">{{ $cell }}</span>
  @elseif(preg_match('/Critical|Overdue|High$/',(string)$cell))<span class="b bad">{{ $cell }}</span>
  @elseif((string)$cell==='New')<span class="b info">New</span>@else{{ $cell }}@endif</td>@endforeach
  <td>@if(!empty($links))<a class="btn ghost sm" href="{{ $links[$loop->index] ?? '#' }}">View</a>@endif</td></tr>@endforeach
</tbody></table></div></div>
@endsection
