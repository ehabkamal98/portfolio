<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\NewMessage;
use App\Models\DailyCount;
use App\Models\Message;
use App\Support\SpamFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    /** Past this, messages still reach the inbox on the site but send no email. */
    private const EMAILS_A_DAY = 30;

    public function store(ContactRequest $request, SpamFilter $filter): RedirectResponse
    {
        if (! $request->isBot()) {
            /** @var array{name: string, email: string, body: string} $data */
            $data = $request->validated();

            // Saved first, so a mail failure never loses a message.
            $message = Message::create([...$data, 'spam_reason' => $filter->reason($data, $request->string('opened')->value())]);

            if ($message->spam_reason === null) {
                DailyCount::add('message');
                RateLimiter::attempt('contact-email', self::EMAILS_A_DAY, fn () => Mail::to(config('portfolio.email'))->queue(new NewMessage($message)), 86400);
            } else {
                Message::spam()->where('created_at', '<', now()->subDays(30))->delete();
            }
        }

        // A spammer sees the same answer as everybody else, so there is nothing to learn from it.
        return redirect()->to(route('home').'#contact')->with('sent', true);
    }
}
