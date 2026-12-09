@extends('layouts.portal')
@section('title','Dashboard')
@section('content')
@php($u = session('user'))
<div class="ph"><div><h1>{{ $eng ? 'My Dashboard' : ($u['role']==='super_admin' ? 'Super Admin Dashboard' : 'Admin Dashboard') }}</h1><span class="mute">Welcome back, {{ $u['name'] }}</span></div>
  @unless($eng)<div style="display:flex;gap:10px">@if($u['role']==='super_admin')<form method="POST" action="{{ route('admin.reminders') }}">@csrf<button class="btn ghost sm">✉ Send maintenance reminders now</button></form>@endif<a class="btn ghost sm" href="{{ route('admin.alerts.create') }}">+ Alert</a><a class="btn sm" href="{{ route('admin.maintenance.create') }}">+ Maintenance</a></div>@endunless</div>
<div class="grid g4" style="margin-bottom:22px">
@foreach($k as [$i,$n,$l])<div class="card kpi"><div class="icon-box">{{ $i }}</div><div><b>{{ $n }}</b><span class="mute">{{ $l }}</span></div></div>@endforeach</div>
<div class="grid" style="grid-template-columns:2fr 1fr;margin-bottom:22px">
  <div class="card"><h3>Alerts per month</h3><div class="bars" style="margin-bottom:28px">@php($mx=max(1,collect($trend)->max(1)))@foreach($trend as [$m,$c])<div style="height:{{ max(4,$c/$mx*100) }}%" title="{{ $c }} alerts"><span>{{ $m }}</span></div>@endforeach</div></div>
  <div class="card"><h3>Health distribution</h3>@foreach($dist as [$l,$c,$v])<div style="display:flex;justify-content:space-between;padding:8px 0"><span class="b {{ $c }}">{{ $l }}</span><b>{{ $v }}%</b></div>@endforeach</div>
</div>
<div class="card scroll"><h3>Active alerts</h3><table class="tbl"><thead><tr><th>Asset</th><th>Issue</th><th>Severity</th><th>Status</th></tr></thead><tbody>
@forelse($recent as $a)<tr><td>{{ $a->asset->code }} {{ $a->asset->name }}</td><td>{{ $a->type }}</td><td><span class="b {{ in_array($a->severity,['Critical','High'])?'bad':'warn' }}">{{ $a->severity }}</span></td><td>{{ $a->status }}</td></tr>@empty<tr><td colspan="4" class="mute center">No active alerts.</td></tr>@endforelse</tbody></table></div>
@endsection
