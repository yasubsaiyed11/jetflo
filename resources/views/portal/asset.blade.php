@extends('layouts.portal')
@section('title',$a->code)
@section('content')
<div class="ph"><div><h1>{{ $a->code }} · {{ $a->name }}</h1><span class="mute">{{ $a->valve_type }} · S/N {{ $a->serial_no }} · {{ $a->location }}</span></div><a class="btn ghost sm" href="{{ route('admin.page',['page'=>'assets']) }}">← Assets</a></div>
<div class="grid g3" style="margin-bottom:22px">
  <div class="card"><h3>Supplied to (company)</h3>@if($a->customer)<p style="margin:0"><b>{{ $a->customer->company ?: $a->customer->name }}</b><br><span class="mute">{{ $a->customer->name }} · {{ $a->customer->email }}<br>{{ $a->customer->phone }}</span></p><a class="btn ghost sm" style="margin-top:10px" href="{{ route('admin.customers.show',$a->customer) }}">View customer</a>@else<p class="mute">Not assigned to any company.</p>@endif</div>
  <div class="card"><h3>Status</h3><p style="margin:0">Health: <b>{{ \App\Support\Portal::band($a->health_score) }}</b><br>Status: {{ $a->status }}<br>Running hours: {{ number_format($a->running_hours) }}<br>Next maintenance: {{ $a->next_maintenance?->format('d M Y') ?? '—' }}</p></div>
  <div class="card"><h3>Assigned engineers</h3><p class="mute" style="margin:0">{{ $a->engineers->pluck('name')->implode(', ') ?: 'None' }}</p></div>
</div>
<div class="card scroll" style="margin-bottom:22px"><h3>Alerts</h3><table class="tbl"><thead><tr><th>Time</th><th>Type</th><th>Severity</th><th>Status</th></tr></thead><tbody>@forelse($a->alerts as $x)<tr><td>{{ $x->created_at->format('d M H:i') }}</td><td>{{ $x->type }}</td><td>{{ $x->severity }}</td><td>{{ $x->status }}</td></tr>@empty<tr><td colspan="4" class="mute center">None</td></tr>@endforelse</tbody></table></div>
<div class="card scroll"><h3>Latest sensor readings</h3><table class="tbl"><thead><tr><th>Time</th><th>Temp °C</th><th>Pressure</th><th>Vibration</th><th>Flow</th></tr></thead><tbody>@forelse($a->readings as $x)<tr><td>{{ $x->recorded_at->format('d M H:i') }}</td><td>{{ $x->temperature }}</td><td>{{ $x->pressure }}</td><td>{{ $x->vibration }}</td><td>{{ $x->flow_rate }}</td></tr>@empty<tr><td colspan="5" class="mute center">No readings</td></tr>@endforelse</tbody></table></div>
@endsection
