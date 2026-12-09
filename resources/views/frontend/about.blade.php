@extends('layouts.public')
@section('title','About Us')
@section('content')
@php($co = config('jetflo.name'))
<div class="pagehead"><div class="wrap"><h1>About Jetflo Engineers</h1><p>Manufacturer and exporter of high-performance industrial valves — Ahmedabad, Gujarat, India</p></div></div>

<section class="sec"><div class="wrap grid g2" style="align-items:center;gap:40px">
  <div class="prose"><span class="eyebrow">Who we are</span><h2>Building the components that keep your industry moving</h2>
    <p><b>Jetflo Engineers</b> is a premier name in the manufacturing and global export of high-performance industrial valves. With a steadfast commitment to engineering excellence, we provide robust flow-control solutions for the world's most demanding industries.</p>
    <p>We understand that in oil &amp; gas, water treatment, chemical processing and power generation, precision is not just a requirement — it is a necessity for safety and efficiency. That is why every valve we make is designed, tested and delivered with reliability in mind.</p>
    <p>Based in Vatva, Ahmedabad, we serve customers across India through a wide distribution network and ship to international markets with a focus on timely delivery and dependable after-sales support.</p>
    <p style="display:flex;gap:10px;flex-wrap:wrap"><a class="btn" href="{{ route('products') }}">View our valves</a><a class="btn ghost" href="{{ route('contact') }}">Contact us</a></p></div>
  <div class="grid g2" style="gap:14px">@foreach(['ball'=>'Ball Valve','gate'=>'Gate Valve','butterfly'=>'Butterfly Valve'] as $f=>$l)<div class="card" style="padding:12px;text-align:center"><div class="pimg" style="margin-bottom:8px"><img src="{{ asset("images/products/$f.jpg") }}" alt="{{ $l }}" style="width:100%;height:100%"></div><b>{{ $l }}</b></div>@endforeach
    <div class="card" style="display:grid;place-items:center;background:var(--blue);color:#fff;text-align:center"><div><b style="font-family:'Zilla Slab',serif;font-size:2rem;display:block">ISO</b>certified manufacturer</div></div></div>
</div></section>

<section class="statband sec" style="padding:48px 0"><div class="wrap grid g4">
  @foreach([['90+','Products'],['12+','Industries served'],['50+','Team members'],['8+','Years of excellence']] as [$n,$l])<div><b>{{ $n }}</b><span>{{ $l }}</span></div>@endforeach
</div></section>

<section class="sec alt"><div class="wrap">
  <div class="center"><span class="eyebrow">Our expertise</span><h2>A complete range of industrial valves</h2><p class="mute" style="max-width:720px;margin:0 auto">We design and manufacture valves that deliver reliable performance in critical service, from everyday water lines to high-pressure process plants.</p></div>
  <div class="grid g3" style="margin-top:32px">
  @foreach([
    ['Ball Valves','Floating and trunnion-mounted ball valves in one-, two- and three-piece designs with blow-out proof stems, full or reduced port, and 3-way / 4-way versions in cast iron, carbon steel, cast steel and stainless steel (304, 316, 316L, CF8, CF8M).'],
    ['Gate Valves','Outside-screw-and-yoke, bolted-bonnet gate valves in cast steel, cast iron and cast stainless steel for ASA 125 to 1500 class, plus forged carbon-steel gate valves in 800, 1500 and 2500 class with screwed, socket-weld or butt-weld ends.'],
    ['Knife Edge Gate Valves','Cast iron and single-seated knife-edge gate valves for slurry, pulp, effluent and other difficult media where a cutting action is needed.'],
    ['Globe Valves','Cast steel, cast stainless and cast iron globe valves (ASA 150, 300, 600 and PN 10 to PN 40), stainless bar-stock globe valves and forged globe valves for throttling and regulation.'],
    ['Check Valves','Swing and piston-lift non-return valves, wafer and dual-plate check valves, and stainless non-slam disc check valves that prevent reverse flow and protect pumps and pipelines.'],
    ['Butterfly Valves','Centric-disc valves with moulded or replaceable nitrile seats and epoxy coating, offset-disc and high-performance spherical-disc valves, PTFE / PFA / FEP-lined and damper types.'],
    ['Strainers','Y-type, T-type, pot-type and dirt-box strainers in cast steel, cast stainless, cast iron and forged steel that protect equipment from debris.'],
    ['Plug &amp; Piston Valves','Cast steel self-lubricating plug valves (ASA 150 class) for dependable on/off service.'],
    ['Diaphragm Valves','Rubber-lined and unlined cast iron diaphragm valves for corrosive, abrasive and clean-service applications.']] as [$t,$d])
    <div class="card hover"><div class="icon-box">⚙</div><h3>{!! $t !!}</h3><p class="mute" style="margin:0">{!! $d !!}</p></div>
  @endforeach
  </div>
</div></section>

<section class="sec"><div class="wrap grid g2" style="gap:40px;align-items:start">
  <div class="prose"><span class="eyebrow">Industries we serve</span><h2>Reliable in the world's most demanding sectors</h2>
    <p>Our valves are engineered for critical sectors where failure is not an option. We supply customers in more than a dozen industries, including:</p>
    <ul class="checks"><li><b>Oil &amp; Gas</b> — pipelines, process lines and utilities</li><li><b>Water Treatment</b> — supply, distribution, treatment and wastewater</li><li><b>Chemical Processing</b> — corrosive and process media</li><li><b>Power Generation</b> — steam, boiler feed, cooling and auxiliary systems</li></ul>
    <p>Each application has its own pressure, temperature and media requirements, so our team helps customers choose the right valve type, material and pressure class.</p></div>
  <div class="prose"><span class="eyebrow">Quality you can trust</span><h2>Quality is the cornerstone of our operations</h2>
    <p>As an ISO-certified manufacturer we follow stringent international standards at every stage of production — from material selection through machining and assembly to final pressure testing. Our quality-assurance protocols ensure that every valve leaving our facility is built to last and to perform under pressure.</p>
    <p>We hold and publish documents that support our product quality:</p>
    <ul class="checks"><li>Fire Safe Certificate</li><li>NSIC Certificate</li><li>Type Test Certificate</li><li>ZED Certificate</li></ul>
    <p><a class="btn ghost sm" href="{{ route('certificates') }}">View our certificates</a></p></div>
</div></section>

<section class="sec alt"><div class="wrap">
  <div class="center"><span class="eyebrow">Why choose us</span><h2>Why choose Jetflo Engineers?</h2></div>
  <div class="grid g4" style="margin-top:28px">
  @foreach([['🛡','Proven reliability','High-performance solutions designed for longevity.'],['🏭','Industry versatility','Specialised products for diverse industrial applications.'],['🤝','Customer-centric approach','Dedicated to understanding and meeting the unique needs of every client.'],['✔','Certified excellence','Adherence to ISO standards and global manufacturing benchmarks.']] as [$i,$t,$d])
    <div class="card"><div class="icon-box">{{ $i }}</div><h3 style="font-size:1.1rem">{{ $t }}</h3><p class="mute" style="margin:0">{{ $d }}</p></div>
  @endforeach</div>
</div></section>

<section class="sec"><div class="wrap grid g2" style="gap:40px;align-items:start">
  <div class="prose"><span class="eyebrow">Our global footprint</span><h2>From Ahmedabad to the world</h2>
    <p>Based in India, we take pride in an extensive distribution network that ensures Pan-India availability. Our reach extends far beyond domestic borders — we are a trusted exporter, delivering Indian engineering to international markets with timely delivery and exceptional after-sales support.</p></div>
  <div class="prose"><span class="eyebrow">Our digital platform</span><h2>Valve care that does not end at delivery</h2>
    <p>This website goes beyond a catalogue. Customers can order online, pay securely and download receipts, see which valves were supplied to their company, and view alerts for those valves. Automatic reminders are emailed before maintenance is due, and customers can request service with a single click — helping every valve we supply keep working safely and efficiently.</p></div>
</div></section>

<section class="sec alt"><div class="wrap"><div class="cta"><h2>Partner with us for flow-control you can trust</h2><p style="color:#e4ded8">{{ config('jetflo.address') }}<br>{{ config('jetflo.phone') }} · {{ config('jetflo.email') }}</p><p style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap"><a class="btn amber" href="{{ route('contact') }}">Request a Quote</a><a class="btn ghost" style="color:#fff;border-color:#fff" href="https://wa.me/{{ config('jetflo.whatsapp') }}" target="_blank" rel="noopener">WhatsApp us</a></p></div></div></section>
@endsection
