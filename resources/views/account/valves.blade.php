@extends('layouts.public')
@section('title','My Valves & Alerts')
@section('content')
<div class="pagehead"><div class="wrap"><h1>My Valves &amp; Alerts</h1><p>The valves registered to your account, with their maintenance history and any open alerts</p></div></div>
<section class="sec"><div class="wrap">

  <h2 style="margin-bottom:4px">My Valves</h2>
  <p class="mute" style="margin-top:0">Every valve we've delivered to you, in one place — so you always know exactly what you own and when it's due for care.</p>
  @if($assets->isEmpty())
    <div class="card center" style="padding:40px"><p class="mute">No valves registered to your account yet. Once your order is paid and dispatched, it will appear here automatically.</p><a class="btn" href="{{ route('products') }}" style="margin-top:8px">Browse valves</a></div>
  @else
  <div class="grid g2" style="margin-bottom:8px">
  @foreach($assets as $a)
    @php($due = $a->next_maintenance && $a->next_maintenance->lte(now()->addDays(config('jetflo.reminder_days'))))
    <div class="card">
      <div style="display:flex;gap:14px">
        <div class="pimg" style="width:96px;height:96px;flex:none;margin:0">@if($a->image_url)<img src="{{ str_starts_with($a->image_url,'http') ? $a->image_url : asset(ltrim($a->image_url,'/')) }}" alt="{{ $a->name }}" style="width:100%;height:100%;object-fit:cover">@endif</div>
        <div style="flex:1;min-width:0">
          <div style="display:flex;justify-content:space-between;gap:8px;align-items:start">
            <h3 style="margin:0;font-size:1.1rem">{{ $a->name }}</h3>
            <span class="b {{ $a->status==='Critical'?'bad':($a->status==='Under Maintenance'?'warn':'ok') }}">{{ $a->status }}</span>
          </div>
          <p class="mute" style="font-size:.85rem;margin:4px 0">Valve code {{ $a->code }} @if($a->serial_no) · S/N {{ $a->serial_no }}@endif</p>
          @if($a->source==='purchased' && $a->order)<p class="mute" style="font-size:.85rem;margin:0">Ordered as <a href="{{ route('account.orders.show',$a->order) }}">#{{ $a->order->number }}</a> · Delivered {{ $a->delivered_on?->format('d M Y') ?? '—' }}</p>
          @else<p class="mute" style="font-size:.85rem;margin:0">Supplied by {{ config('jetflo.name') }}@if($a->installed_on) · Installed {{ $a->installed_on->format('d M Y') }}@endif</p>@endif
        </div>
      </div>
      <div class="grid g2" style="margin-top:14px;gap:8px">
        <div><span class="mute" style="font-size:.78rem">LOCATION</span><br>{{ $a->location ?: '—' }}</div>
        <div><span class="mute" style="font-size:.78rem">HEALTH</span><br>{{ \App\Support\Portal::band($a->health_score) }}</div>
        <div><span class="mute" style="font-size:.78rem">NEXT MAINTENANCE</span><br>{{ $a->next_maintenance?->format('d M Y') ?? '—' }} @if($due)<span class="b bad">Due soon</span>@endif</div>
        <div><span class="mute" style="font-size:.78rem">WARRANTY</span><br>@if($a->warranty_until)@if($a->warranty_until->isFuture())Until {{ $a->warranty_until->format('d M Y') }}@else<span class="b warn">Expired {{ $a->warranty_until->format('d M Y') }}</span>@endif @else—@endif</div>
      </div>
      <form method="POST" action="{{ route('account.valves.service',$a) }}" style="margin-top:12px">@csrf<button class="btn {{ $due?'amber':'ghost' }} sm block">Request service for this valve</button></form>
    </div>
  @endforeach
  </div>
  @endif

  <h2 style="margin:36px 0 4px">My Alerts</h2>
  <p class="mute" style="margin-top:0">Anything that needs your attention on the valves above.</p>
  <div class="card scroll"><table class="tbl"><thead><tr><th>Date</th><th>Valve</th><th>Alert</th><th>Severity</th><th>Status</th><th>Message</th></tr></thead><tbody>
  @forelse($alerts as $a)<tr><td>{{ $a->created_at->format('d M') }}</td><td>{{ $a->asset->code }}</td><td>{{ $a->type }}</td><td><span class="b {{ in_array($a->severity,['Critical','High'])?'bad':'warn' }}">{{ $a->severity }}</span></td><td>{{ $a->status }}</td><td class="mute">{{ $a->message }}</td></tr>
  @empty<tr><td colspan="6" class="center mute" style="padding:30px">No alerts. All good.</td></tr>@endforelse</tbody></table></div>
</div></section>
@endsection
