<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OwnerContactNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param array<string, mixed> $record
     * @param array<string, mixed>|null $ai
     */
    public function __construct(
        public readonly array $record,
        public readonly ?array $ai,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новое обращение с сайта: '.$this->record['name'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact.owner',
        );
    }
}
