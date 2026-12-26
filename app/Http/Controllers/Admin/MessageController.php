<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyCount;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $spam = $request->routeIs('admin.messages.spam');

        return view('admin.messages.index', [
            'spam' => $spam,
            'spamCount' => Message::spam()->count(),
            'messages' => ($spam ? Message::spam() : Message::inbox())->latest('id')->paginate(20),
            'counts' => DailyCount::query()->where('day', '>=', now()->subDays(29)->toDateString())
                ->selectRaw('action, sum(total) as total')->groupBy('action')->pluck('total', 'action'),
        ]);
    }

    public function show(Message $message): View
    {
        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.messages.show', ['message' => $message]);
    }

    /** Moves a message to spam, or back to the inbox. */
    public function update(Request $request, Message $message): RedirectResponse
    {
        $spam = $request->boolean('spam');
        $message->update(['spam_reason' => $spam ? 'Marked by you' : null]);

        return redirect()->route('admin.messages.index')
            ->with('status', $spam ? 'Moved to spam. New messages from this address will go there too.' : 'Moved to your messages.');
    }

    public function clear(): RedirectResponse
    {
        Message::spam()->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Spam deleted.');
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message deleted.');
    }
}
