@extends('admin.layout')
@section('title', $message->name)
@section('content')
@if ($message->spam_reason)<p class="note">In spam: {{ $message->spam_reason }}</p>@endif
<p>{{ $message->email }}@if ($message->phone), {{ $message->phone }}@endif</p>
<p>{{ $message->created_at->timezone('Africa/Cairo')->format('j F Y, g:i a') }}, Cairo time</p>
<div class="body">{{ $message->body }}</div>
<div class="acts"><a class="btn" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: your message') }}">Reply by email</a>
@if ($message->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}">Call</a>@endif
<form method="post" action="{{ route('admin.messages.update', $message) }}">@csrf @method('put')<input type="hidden" name="spam" value="{{ $message->spam_reason ? 0 : 1 }}"><button class="del plain">{{ $message->spam_reason ? 'Not spam' : 'Mark as spam' }}</button></form>
<form method="post" action="{{ route('admin.messages.destroy', $message) }}">@csrf @method('delete')<button class="del">Delete message</button></form></div>
@endsection
