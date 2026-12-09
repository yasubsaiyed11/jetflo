@extends('layouts.portal')
@section('title',$c->name)
@section('content')
<div class="ph"><div><h1>{{ $c->company ?: $c->name }}</h1><span class="mute">{{ $c->name }} · {{ $c->email }} · {{ $c->phone ?: 'no phone' }}</span></div><a class="btn ghost sm" href="{{ route('admin.page',['page'=>'customers']) }}">← Customers</a></div>
<div class="grid g2" style="margin-bottom:22px;align-items:start">
  <div class="card"><h3>Customer details</h3><p class="mute" style="margin:0">{{ $c->address ?: 'No address on file' }}</p></div>
  <div class="card"><h3>Summary</h3><p class="mute" style="margin:0">{{ $assets->count() }} valves · {{ $alerts->where('status','!=','Resolved')->count() }} open alerts</p></div>
</div>
<div class="card scroll" style="margin-bottom:22px"><h3>Valves</h3><table class="tbl"><thead><tr><th>Code</th><th>Name</th><th>Type</th><th>Serial</th><th>Location</th><th>Health</th><th>Status</th></tr></thead><tbody>
@forelse($assets as $a)<tr><td>{{ $a->code }}</td><td>{{ $a->name }}</td><td>{{ $a->valve_type }}</td><td>{{ $a->serial_no }}</td><td>{{ $a->location }}</td><td>{{ \App\Support\Portal::band($a->health_score) }}</td><td><span class="b info">{{ $a->status }}</span></td></tr>@empty<tr><td colspan="7" class="mute center">No valves.</td></tr>@endforelse</tbody></table></div>
<div class="card scroll"><h3>Alerts for this customer</h3><table class="tbl"><thead><tr><th>Time</th><th>Asset</th><th>Type</th><th>Severity</th><th>Status</th><th>Message</th></tr></thead><tbody>
@forelse($alerts as $a)<tr><td>{{ $a->created_at->format('d M H:i') }}</td><td>{{ $a->asset->code }}</td><td>{{ $a->type }}</td><td><span class="b {{ in_array($a->severity,['Critical','High'])?'bad':'warn' }}">{{ $a->severity }}</span></td><td>{{ $a->status }}</td><td class="mute">{{ $a->message }}</td></tr>@empty<tr><td colspan="6" class="mute center">No alerts.</td></tr>@endforelse</tbody></table></div>
@endsection
