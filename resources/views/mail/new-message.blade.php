<x-mail::message>
# {{ $contact->name }} wrote to you

**Email:** {{ $contact->email }}
@if ($contact->phone)
**Phone:** {{ $contact->phone }}
@endif

<x-mail::panel>
@foreach (preg_split('/\R/', $contact->body) as $line)
{{ $line }}<br>
@endforeach
</x-mail::panel>

Reply to this email to answer {{ $contact->name }} directly.

<x-mail::button :url="route('admin.messages.index')">
Open the inbox
</x-mail::button>
</x-mail::message>
