<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $userData;

    public function __construct(array $userData)
    {
        $this->userData = $userData;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('noreply@3dspareparts.it', '3D Spare Parts'),
            replyTo: [
                new Address($this->userData['email'], $this->userData['name']),
            ],
            subject: 'Richiesta supporto ricambi 3D - ' . $this->userData['name'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mails.contact-mail',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}