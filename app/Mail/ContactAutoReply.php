<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Mailtrap\EmailHeader\CategoryHeader;

class ContactAutoReply extends Mailable
{

    public function __construct(
        public string $senderName,
    ) {
        $this->withSymfonyMessage(function ($message) {
            $message->getHeaders()->add(new CategoryHeader('auto-reply'));
        });
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We received your message',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.contact-auto-reply',
        );
    }
}
