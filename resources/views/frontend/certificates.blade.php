@extends('layouts.public')
@section('title','Certificates')
@section('content')
<div class="pagehead"><div class="wrap"><h1>Certificates</h1><p>Our approvals and certifications — view or download as PDF</p></div></div>
<section class="sec"><div class="wrap grid g2">
@forelse($certs as $c)
  <div class="card"><div class="icon-box">📄</div><h3>{{ $c->title }}</h3>@if($c->issued_by)<span class="tag">{{ $c->issued_by }}</span>@endif
    <p class="mute">{{ $c->description }}</p>
    @if($c->url)<details><summary class="btn sm" style="list-style:none;display:inline-flex">View PDF</summary><iframe src="{{ $c->url }}" title="{{ $c->title }}" style="width:100%;height:520px;border:1px solid var(--line);border-radius:10px;margin-top:12px"></iframe></details>
      <a class="btn ghost sm" style="margin-top:8px" href="{{ $c->url }}" target="_blank" rel="noopener" download>Download</a>
    @else<p class="mute"><i>PDF not uploaded yet.</i></p>@endif</div>
@empty<p class="mute">No certificates published yet.</p>@endforelse
</div></section>
@endsection
