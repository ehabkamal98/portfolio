@extends('admin.layout')
@section('title', $spam ? 'Spam' : 'Messages')
@section('content')
@if ($spam)
<p>The form caught these and sent you no email about them. They are deleted after 30 days.</p>
@else
<p>The last 30 days</p>
<dl class="nums">
@foreach (App\Models\DailyCount::ACTIONS as $action => $label)
<div><dt>{{ $label }}</dt><dd>{{ number_format((int) ($counts[$action] ?? 0)) }}</dd></div>
@endforeach
</dl>
@endif
<div class="acts tabs"><a href="{{ route('admin.messages.index') }}" @if (! $spam) aria-current="page" @endif>Messages</a><a href="{{ route('admin.messages.spam') }}" @if ($spam) aria-current="page" @endif>Spam ({{ $spamCount }})</a>
@if ($spam && $spamCount)<form method="post" action="{{ route('admin.messages.clear') }}">@csrf @method('delete')<button class="del">Delete all spam</button></form>@endif</div>
@forelse ($messages as $message)
<a class="row {{ $message->read_at ? '' : 'new' }}" href="{{ route('admin.messages.show', $message) }}"><b>{{ $message->name }}</b><span>{{ $spam ? $message->spam_reason.': ' : '' }}{{ $message->body }}</span><span>{{ $message->created_at->diffForHumans() }}</span></a>
@empty
<p>@if ($spam) No spam. @else No messages yet. New ones appear here and arrive at {{ config('portfolio.email') }}. @endif</p>
@endforelse
@if ($messages->hasPages())
<div class="acts" style="margin-top:28px">@if ($messages->previousPageUrl())<a href="{{ $messages->previousPageUrl() }}">Newer</a>@endif @if ($messages->nextPageUrl())<a href="{{ $messages->nextPageUrl() }}">Older</a>@endif</div>
@endif
@endsection
