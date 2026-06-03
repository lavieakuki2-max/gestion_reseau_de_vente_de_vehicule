<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public $record;
    public $mode;

    public function __construct($record, $mode)
    {
        $this->record = $record;
        $this->mode = $mode;
    }

    public function envelope(): Envelope
    {
        $subject = $this->mode === 'louer' ? 'Votre demande de location - AutoDrive' : 'Votre demande d\'achat - AutoDrive';
        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-confirmed',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
