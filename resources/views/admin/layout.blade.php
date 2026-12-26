<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>@yield('title') | Portfolio admin</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/css/site.css?v={{ filemtime(public_path('css/site.css')) }}">
<link rel="stylesheet" href="/css/admin.css?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<div class="w">
@auth
<div class="top"><b>Portfolio admin</b>
<a href="{{ route('admin.messages.index') }}" @if (request()->routeIs('admin.messages.*')) aria-current="page" @endif>Messages</a>
<a href="{{ route('admin.projects.index') }}" @if (request()->routeIs('admin.projects.*')) aria-current="page" @endif>Projects</a>
<a href="{{ route('home') }}">View site</a>
<form method="post" action="{{ route('admin.logout') }}">@csrf<button>Sign out</button></form></div>
@endauth
<main>
<h1>@yield('title')</h1>
@if (session('status'))<p class="note" role="status">{{ session('status') }}</p>@endif
@yield('content')
</main>
</div>
</body>
</html>
