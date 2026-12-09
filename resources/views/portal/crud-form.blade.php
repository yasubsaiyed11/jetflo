@extends('layouts.portal')
@section('title',$item?'Edit '.$c['title']:'Add '.$c['title'])
@section('content')
<div class="ph"><h1>{{ $item ? 'Edit' : 'Add' }} · {{ $c['title'] }}</h1><a class="btn ghost sm" href="{{ route('admin.crud.index',$res) }}">← Back</a></div>
@if($errors->any())<div class="demo" style="background:#fee2e2;border-color:#fca5a5;color:#991b1b">{{ $errors->first() }}</div>@endif
<div class="card" style="max-width:820px"><form method="POST" enctype="multipart/form-data" action="{{ $item ? route('admin.crud.update',[$res,$item->id]) : route('admin.crud.store',$res) }}">@csrf @if($item)@method('PUT')@endif
@foreach($c['fields'] as $f)@php($n=$f['name'])@php($val = old($n, $item && $f['type']!=='password' ? ($item->$n instanceof \Carbon\CarbonInterface ? $item->$n->format('Y-m-d') : $item->$n) : ($f['default'] ?? '')))
<div class="f">
  @if($f['type']==='checkbox')<label style="display:flex;gap:8px;font-weight:500"><input type="checkbox" name="{{ $n }}" value="1" style="width:auto" @checked((bool)$val)> {{ $f['label'] }}</label>
  @else<label>{{ $f['label'] }}@if(!empty($f['req']))<span style="color:var(--bad)"> *</span>@endif</label>
    @if($f['type']==='textarea')<textarea name="{{ $n }}" rows="4">{{ $val }}</textarea>
    @elseif($f['type']==='select')@php($opts = $f['options'] instanceof \Closure ? ($f['options'])() : $f['options'])<select name="{{ $n }}">@if(!empty($f['nullable']) || empty($f['req']))<option value="">— none —</option>@endif @foreach($opts as $k=>$l)<option value="{{ $k }}" @selected((string)$val===(string)$k)>{{ $l }}</option>@endforeach</select>
    @elseif($f['type']==='file')<input type="file" name="{{ $n }}" accept="application/pdf">@if($item && $item->$n)<small class="mute">Current: {{ $item->$n }}</small>@endif
    @else<input type="{{ $f['type']==='number'?'number':$f['type'] }}" name="{{ $n }}" value="{{ $val }}" @if($f['type']==='password') autocomplete="new-password" @endif>@endif
  @endif
</div>@endforeach
<button class="btn">{{ $item ? 'Save changes' : 'Create' }}</button></form></div>
@endsection
