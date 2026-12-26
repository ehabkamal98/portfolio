<?php

namespace App\Mail;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewMessage extends Mailable
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    public int $backoff = 60;

    public function __construct(public Message $contact) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            // Reply goes straight to the visitor.
            replyTo: [new Address($this->contact->email, $this->contact->name)],
            subject: 'Portfolio message from '.$this->contact->name,
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.new-message');
    }
}
