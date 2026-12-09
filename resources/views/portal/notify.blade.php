@extends('layouts.portal')
@section('title','New '.$kind)
@section('content')
<div class="ph"><h1>{{ $kind === 'Alert' ? 'Create alert' : 'Schedule maintenance' }}</h1><a class="btn ghost sm" href="{{ route('admin.page',['page'=>strtolower($kind).'s']) }}">← Back</a></div>
@if($errors->any())<div class="demo" style="background:#fee2e2;border-color:#fca5a5;color:#991b1b">{{ $errors->first() }}</div>@endif<div class="card" style="max-width:820px"><form method="POST" action="{{ route('admin.notify.store') }}">@csrf<input type="hidden" name="kind" value="{{ $kind }}">
  <div class="row"><div class="f"><label>Asset</label><select name="asset">@foreach($assets as $a)<option value="{{ $a->code }}">{{ $a->code }} – {{ $a->name }}</option>@endforeach</select></div>
  @if($kind==='Alert')<div class="f"><label>Alert type</label><select name="type"><option>High temperature</option><option>Pressure out of range</option><option>High vibration</option><option>Critical health</option><option>Maintenance due</option><option>Stale readings</option></select></div>
  @else<div class="f"><label>Maintenance type</label><select name="type"><option>Preventive</option><option>Corrective</option><option>Inspection</option><option>Emergency</option></select></div>@endif</div>
  <div class="row">@if($kind==='Alert')<div class="f"><label>Severity</label><select name="severity"><option>Low</option><option>Medium</option><option>High</option><option>Critical</option></select></div>
  @else<div class="f"><label>Scheduled date</label><input type="date" name="date"></div>@endif
  <div class="f"><label>Assign to</label><select name="assignee"><option value="">Unassigned</option>@foreach($engineers as $e)<option value="{{ $e->id }}">{{ $e->name }}</option>@endforeach</select></div></div>
  <div class="f"><label>{{ $kind==='Alert' ? 'Message' : 'Description' }}</label><textarea name="message" rows="4"></textarea></div>
  <div style="background:var(--blue2);border-radius:12px;padding:18px;margin-bottom:18px"><h3 style="font-size:1rem">📧 Email notification</h3>
    <div class="row"><div class="f"><label>Send to (email)</label><input type="email" name="email_to" placeholder="engineer@company.com" required></div><div class="f"><label>CC (optional)</label><input type="email" name="email_cc" placeholder="manager@company.com"></div></div>
    <label style="display:flex;gap:8px;font-weight:500;margin:0"><input type="checkbox" name="email_send" value="1" checked style="width:auto"> Email this record to the recipients when saved</label></div>
  <button class="btn">Save &amp; send email</button></form></div>
@endsection
