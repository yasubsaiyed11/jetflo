@extends('layouts.portal')
@section('title','Permissions')
@section('content')
<div class="ph"><h1>Roles &amp; Permissions</h1></div>

<div class="card" style="margin-bottom:22px">
  <h3>Manage customer valves, alerts &amp; maintenance</h3>
  <p class="mute">Super Admin always has full access. Grant this to a Limited Admin so they can create alerts/maintenance for customers, and tag a paid order's valves as delivered. Turn it off to restrict a Limited Admin to view-only.</p>
  <div class="scroll"><table class="tbl"><thead><tr><th>Limited Admin</th><th>Email</th><th>Can manage valves, alerts &amp; maintenance</th></tr></thead><tbody>
  @forelse($admins as $a)
  <tr><td>{{ $a->name }}</td><td class="mute">{{ $a->email }}</td>
    <td><form method="POST" action="{{ route('admin.permissions.update',$a) }}" onchange="this.requestSubmit()">@csrf
      <input type="hidden" name="can_manage_valves" value="0">
      <label style="display:flex;gap:8px;font-weight:500;margin:0"><input type="checkbox" name="can_manage_valves" value="1" style="width:auto" @checked($a->can_manage_valves)> Allowed</label>
    </form></td></tr>
  @empty<tr><td colspan="3" class="center mute" style="padding:24px">No Limited Admin accounts yet.</td></tr>@endforelse
  </tbody></table></div>
</div>

@php($perms = ['products'=>['view','create','update','delete'],'enquiries'=>['view','manage'],'assets'=>['view','create','update','delete'],'maintenance'=>['view','schedule','update','complete'],'alerts'=>['view','acknowledge','resolve'],'reports'=>['view','export'],'users'=>['manage (Super Admin only)'],'customer valves (purchased)'=>['view','tag delivered (see above)']])
<div class="card"><h3>Reference: module access by role</h3><p class="mute" style="font-size:.85rem">Super Admin has every permission below. This table is for reference — the toggle above is the one setting that is actually configurable per Limited Admin.</p>
<div class="scroll"><table class="tbl"><thead><tr><th>Module</th><th>Limited Admin</th></tr></thead><tbody>
@foreach($perms as $m => $acts)<tr><td><b>{{ ucfirst($m) }}</b></td><td class="mute">{{ implode(', ', $acts) }}</td></tr>@endforeach
</tbody></table></div></div>
@endsection
