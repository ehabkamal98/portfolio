<?php

namespace App\Support;

use App\Models\Message;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

/**
 * Decides whether a message from the contact form looks like spam, and says why.
 * Nothing is thrown away: what it catches waits in the Spam list of the admin panel.
 */
class SpamFilter
{
    /** Nobody reads the form and fills it in faster than this. */
    private const SECONDS_TO_FILL = 3;

    private const LINKS_ALLOWED = 2;

    /** The value of the form's hidden "opened" field. */
    public static function stamp(): string
    {
        return Crypt::encryptString((string) now()->getTimestamp());
    }

    /** @param array{name: string, email: string, body: string} $message */
    public function reason(array $message, ?string $stamp): ?string
    {
        $text = Str::lower($message['name'].' '.$message['body']);

        return match (true) {
            $this->wasTooFast($stamp) => 'Sent by a program, not typed in the form',
            Message::spam()->where('email', $message['email'])->exists() => 'This address sent spam before',
            Str::contains($message['name'], ['http://', 'https://', 'www.'], ignoreCase: true) => 'A link in the name',
            Str::contains($text, ['<a ', '[url', '[link']) => 'Link code in the message',
            preg_match_all('~https?://|www\.~', $text) > self::LINKS_ALLOWED => 'Too many links',
            Str::contains($text, config('portfolio.spam_words')) => 'Words that spam uses',
            $this->isInAnotherScript($message['body']) => 'Not in Arabic or a Latin script',
            Message::where('body', $message['body'])->where('created_at', '>', now()->subWeek())->count() > 1 => 'The same text again and again',
            app()->isProduction() && ! $this->canReceiveMail($message['email']) => 'The email address does not exist',
            default => null,
        };
    }

    private function wasTooFast(?string $stamp): bool
    {
        try {
            return now()->getTimestamp() - (int) Crypt::decryptString((string) $stamp) < self::SECONDS_TO_FILL;
        } catch (DecryptException) {
            return true;
        }
    }

    private function isInAnotherScript(string $body): bool
    {
        $letters = preg_match_all('/\p{L}/u', $body);

        return $letters > 0 && preg_match_all('/[\p{Latin}\p{Arabic}]/u', $body) < $letters / 2;
    }

    private function canReceiveMail(string $email): bool
    {
        $domain = Str::afterLast($email, '@').'.';

        // The last check tells a missing domain from a name server that is not answering.
        return checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A') || ! checkdnsrr('gmail.com.', 'MX');
    }
}
