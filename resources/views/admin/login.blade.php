@extends('admin.layout')
@section('title', 'Sign in')
@section('content')
<form class="f" method="post" action="{{ route('login') }}">
@csrf
<label>Email<input type="email" name="email" autocomplete="username" required autofocus value="{{ old('email') }}">@error('email')<span class="err">{{ $message }}</span>@enderror</label>
<label>Password<input type="password" name="password" autocomplete="current-password" required></label>
<label class="chk"><input type="checkbox" name="remember" value="1">Keep me signed in</label>
<button class="btn">Sign in</button>
</form>
@endsection
