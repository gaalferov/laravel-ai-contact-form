<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Mailtrap\EmailHeader\CategoryHeader;

class ContactNotification extends Mailable
{

    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $messageSubject,
        public string $messageBody,
        public string $category,
        public string $urgency,
        public string $reason,
    ) {
        $this->withSymfonyMessage(function ($message) {
            $message->getHeaders()->add(new CategoryHeader($this->category));
        });
    }

    public function envelope(): Envelope
    {
        $urgencyPrefix = $this->urgency === 'high' ? '[URGENT] ' : '';

        return new Envelope(
            replyTo: [new Address($this->senderEmail, $this->senderName)],
            subject: "{$urgencyPrefix}[{$this->category}] Contact form: {$this->messageSubject}",
            metadata: [
                'category' => $this->category,
                'urgency' => $this->urgency,
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.contact-notification',
        );
    }
}
