@extends('layouts.public')
@section('title','Contact')
@section('content')
<div class="pagehead"><div class="wrap"><h1>Contact &amp; Feedback</h1><p>We usually reply within one business day</p></div></div>
<section class="sec"><div class="wrap grid g2" style="align-items:start">
  <div class="card"><h2>Send us a message</h2><form method="POST" action="{{ route('contact.send') }}">@csrf
    <div class="row"><div class="f"><label>Name</label><input name="name" required></div><div class="f"><label>Email</label><input type="email" name="email" required></div></div>
    <div class="f"><label>Phone</label><input name="phone"></div><div class="f"><label>Message</label><textarea name="message" rows="5" required></textarea></div><button class="btn">Send message</button></form></div>
  <div>
    <div class="card" style="margin-bottom:22px"><h3>Office</h3><p class="mute">{{ config('jetflo.address') }}<br>{{ config('jetflo.email') }} · {{ config('jetflo.phone') }}</p></div>
    <div class="card"><h3>Feedback</h3><form method="POST" action="{{ route('feedback.send') }}">@csrf
      <div class="f"><label>Rating</label><select name="rating"><option>5 – Excellent</option><option>4 – Good</option><option>3 – Average</option><option>2 – Poor</option></select></div>
      <div class="f"><label>Comments</label><textarea name="comments" rows="3"></textarea></div><button class="btn ghost">Submit feedback</button></form></div>
  </div>
</div>
<div class="wrap" style="margin-top:28px"><div class="card" style="padding:0;overflow:hidden">
  <iframe title="Our location" width="100%" height="380" style="border:0;display:block" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="{{ config('jetflo.map_embed') }}"></iframe>
  <div style="padding:16px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center"><span class="mute">{{ config('jetflo.address') }}</span>
  <a class="btn" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode(config('jetflo.map_destination')) }}">Get directions</a></div></div></div></section>
@endsection
