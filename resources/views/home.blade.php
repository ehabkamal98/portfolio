@php($c = config('portfolio'))
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $c['name'] }}, senior full-stack developer</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Senior full-stack developer and team lead in Giza, Egypt. Laravel, Vue.js and React. CRMs, ride-hailing, schools, bookings and city services.">
<link rel="canonical" href="{{ route('home') }}">
<meta property="og:title" content="{{ $c['name'] }}">
<meta property="og:description" content="I build the software behind busy businesses. Walk through a city of my software, built on a chip.">
<meta property="og:image" content="{{ asset('img/share.png') }}">
<meta property="og:url" content="{{ route('home') }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="preload" href="/fonts/instrument-sans.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/jetbrains-mono.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/css/site.css?v={{ filemtime(public_path('css/site.css')) }}">
<link rel="stylesheet" href="/css/home.css?v={{ filemtime(public_path('css/home.css')) }}">
</head>
<body>
<div class="w">
<header><b>{{ $c['name'] }}</b><a href="#projects">Projects</a><a href="#skills">Skills</a><a href="#about">How I work</a><a href="#contact">Contact</a></header>
<main class="stage" id="stage">
<div class="say" id="say"><h1>I am Ehab. I build the software behind busy businesses.</h1>
<p>Call centres, ride-hailing, schools, bookings, city services. Senior full-stack developer and team lead, mostly Laravel, freelancing since 2019.</p>
<div class="win"><div class="tab"><span>app/Ehab.php</span></div><pre class="nums"><span><span class="k">class</span> <span class="t">Ehab</span> <span class="k">extends</span> <span class="t">Developer</span></span><span>{</span><span>	<span class="k">public</span> $stack = [<span class="s">'Laravel'</span>, <span class="s">'Vue'</span>,</span><span>		<span class="s">'React'</span>, <span class="s">'Angular'</span>,</span><span>		<span class="s">'Next.js'</span>, <span class="s">'Flutter'</span>];</span><span>	<span class="k">public</span> $led = [<span class="s">'Drovox'</span>, <span class="s">'Yozya'</span>];</span><span></span><span>	<span class="k">public function</span> <span class="f">work</span>(): <span class="t">Collection</span></span><span>	{</span><span>		<span class="c">// {{ $projects->count() }} systems, one building each</span></span><span>		<span class="k">return</span> <span class="t">Project</span>::<span class="f">published</span>()-&gt;<span class="f">get</span>();<i class="caret" aria-hidden="true"></i></span><span>	}</span><span>}</span></pre></div>
<div class="nav"><a href="#projects">See all the projects</a><a href="#contact">Write to me</a></div></div>
<div class="model" id="model"><img src="/img/city.webp?v={{ filemtime(public_path('img/city.webp')) }}" alt="A small city built on a computer chip. Each building stands for one software project."><div class="ev" id="ev" aria-hidden="true"></div><div class="lb" id="lb"></div><button class="out" id="out" hidden><svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 8H3M7 4 3 8l4 4"/></svg>Whole city</button></div>
<p class="hint" id="hint">Each building is software I worked on. Drag to turn the city, pick a building to open it.</p>
</main>
</div>

<section id="projects"><div class="w"><h2>All the projects</h2><div id="idx">
@foreach (App\Models\Project::KINDS as $kind => $title)
@continue($projects->where('kind', $kind)->isEmpty())
<div class="win"><h3 class="tab"><span>{{ $title }}</span></h3>
@foreach ($projects->where('kind', $kind) as $project)
<button class="it" data-k="{{ $project->slug }}"><span><b>{{ $project->name }}</b><span class="r">{{ $project->role }}</span></span><span>{{ $project->summary }}</span><span class="js">[@foreach (explode(', ', $project->stack) as $tool)<span class="s">'{{ $tool }}'</span>@if (! $loop->last), @endif
@endforeach]</span></button>
@endforeach
</div>
@endforeach
</div></div></section>

<section id="skills"><div class="w"><h2>What I work with</h2>
<div class="win"><div class="tab"><span>stack.json</span></div><div class="json">{<dl>
<div><dt class="k">"backend":</dt><dd>[<span class="s">"PHP"</span>, <span class="s">"Laravel"</span>, <span class="s">"Livewire"</span>, <span class="s">"Odoo"</span>, <span class="s">"REST APIs"</span>, <span class="s">"webhooks"</span>, <span class="s">"multi-tenant systems"</span>],</dd></div>
<div><dt class="k">"frontend":</dt><dd>[<span class="s">"Vue.js"</span>, <span class="s">"React"</span>, <span class="s">"Angular"</span>, <span class="s">"Next.js"</span>, <span class="s">"Tailwind CSS"</span>],</dd></div>
<div><dt class="k">"mobile":</dt><dd>[<span class="s">"Flutter"</span>, <span class="s">"push notifications"</span>],</dd></div>
<div><dt class="k">"data":</dt><dd>[<span class="s">"MySQL"</span>, <span class="s">"PostgreSQL"</span>, <span class="s">"Firebase"</span>, <span class="s">"query tuning"</span>, <span class="s">"geospatial queries"</span>],</dd></div>
<div><dt class="k">"realtime":</dt><dd>[<span class="s">"WebSockets"</span>, <span class="s">"Pusher"</span>, <span class="s">"Socket.IO"</span>, <span class="s">"Laravel Echo"</span>],</dd></div>
<div><dt class="k">"cache_and_queues":</dt><dd>[<span class="s">"Redis"</span>, <span class="s">"Laravel Horizon"</span>],</dd></div>
<div><dt class="k">"payments":</dt><dd>[<span class="s">"Stripe"</span>, <span class="s">"HyperPay"</span>, <span class="s">"Paymob"</span>, <span class="s">"PayTabs"</span>],</dd></div>
<div><dt class="k">"maps":</dt><dd>[<span class="s">"Google Maps"</span>, <span class="s">"OpenStreetMap"</span>, <span class="s">"Leaflet"</span>, <span class="s">"flutter_map"</span>],</dd></div>
<div><dt class="k">"servers_and_testing":</dt><dd>[<span class="s">"AWS"</span>, <span class="s">"DigitalOcean"</span>, <span class="s">"Ubuntu"</span>, <span class="s">"Nginx"</span>, <span class="s">"Docker"</span>, <span class="s">"CI/CD"</span>, <span class="s">"PHPUnit"</span>, <span class="s">"Pest"</span>, <span class="s">"Larastan"</span>]</dd></div>
</dl>}</div></div></div></section>

<section id="about"><div class="w"><h2>How I work</h2>
<div class="win"><div class="tab"><span>tests/HowIWorkTest.php</span></div><div class="tests">
<div><h3><span class="f">it</span>(<span class="s">'starts with the problem'</span>, <span class="nb"><span class="k">function</span> () {</span></h3><p>Before I write code I ask what people will do with it. Then I write the spec, agree the estimate, and keep the client close until the system is live. I work in Arabic and English.</p></div>
<div><h3><span class="f">it</span>(<span class="s">'leads backend teams'</span>, <span class="nb"><span class="k">function</span> () {</span></h3><p>At Drovox and Yozya I led remote teams, set the architecture and agreed the API contracts before anyone started building.</p></div>
<div><h3><span class="f">it</span>(<span class="s">'uses AI, and checks it'</span>, <span class="nb"><span class="k">function</span> () {</span></h3><p>Claude Code and Cursor are part of my day: features, tests, refactoring, documentation. Tests and static analysis run on the result, and I review it before it ships.</p></div>
<div><h3><span class="f">it</span>(<span class="s">'connects AI to real systems'</span>, <span class="nb"><span class="k">function</span> () {</span></h3><p>For a complaints platform I built the APIs, signed webhooks and the human review step behind an AI agent. I also co-developed a school chatbot for fees and attendance.</p></div>
</div></div></div></section>

<footer id="contact" class="w">
<div class="talk">
<div class="reach"><h2>Write to me</h2>
<p>Tell me what the system should do, who will use it and when you need it. If you already have code, tell me what it runs on. Arabic or English, both are fine.</p>
<ul class="ways">
@if ($c['whatsapp'])
<li><a data-hit="whatsapp" href="https://wa.me/{{ $c['whatsapp'] }}" target="_blank" rel="noopener"><b>WhatsApp</b><span>{{ '@'.$c['whatsapp'] }}</span></a></li>
@endif
{{-- The address is put together in the browser, so programs that collect addresses do not find it here. --}}
<li id="mail" data-at="{{ base64_encode($c['email']) }}" hidden></li>
</ul></div>
<div class="win"><div class="tab"><span>POST /contact</span></div>
@if (session('sent'))
<div class="ok" role="status"><p class="code"><span class="c">HTTP/1.1</span> <span class="s">201 Created</span></p><h3>Thank you. Your message reached me.</h3><p>I will reply to the email address you gave.@if ($c['whatsapp']) If it is urgent, use WhatsApp.@endif</p></div>
@else
<form class="f" id="form" method="post" action="{{ route('contact') }}">
@csrf
<input type="hidden" name="opened" value="{{ App\Support\SpamFilter::stamp() }}">
<label>Your name<input id="name" name="name" autocomplete="name" maxlength="120" required value="{{ old('name') }}" @error('name') aria-invalid="true" @enderror>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
<label>Email<input id="email" type="email" name="email" autocomplete="email" maxlength="190" required value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>@error('email')<span class="err">{{ $message }}</span>@enderror</label>
<label class="all">Message<textarea id="body" name="body" dir="auto" minlength="10" maxlength="5000" required @error('body') aria-invalid="true" @enderror>{{ old('body') }}</textarea>@error('body')<span class="err">{{ $message }}</span>@enderror</label>
<label class="all"><span>Phone <small>(optional, for a call back)</small></span><input id="phone" type="tel" name="phone" autocomplete="tel" maxlength="40" value="{{ old('phone') }}" @error('phone') aria-invalid="true" @enderror>@error('phone')<span class="err">{{ $message }}</span>@enderror</label>
<div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<button class="btn" id="send">Send message</button>
</form>
@endif
</div>
</div>
<div class="foot">@foreach ($c['links'] as $label => $url)<a href="{{ $url }}" rel="me noopener">{{ $label }}</a>@endforeach<span>Giza, Egypt. Built with Laravel {{ (int) app()->version() }} and three.js</span></div>
</footer>

<script type="application/json" id="projects-data">{!! json_encode($projects->map->toModel(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
<script src="/js/three.r128.min.js" defer></script>
<script src="/js/city.js?v={{ filemtime(public_path('js/city.js')) }}" defer></script>
</body>
</html>
