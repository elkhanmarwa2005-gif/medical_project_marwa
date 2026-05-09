<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Appointment;

class AppointmentStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment;
    public $statusAction;

    public function __construct(Appointment $appointment, string $statusAction)
    {
        $this->appointment = $appointment;
        $this->statusAction = $statusAction; // 'accepted', 'rejected', 'cancelled'
    }

    public function envelope(): Envelope
    {
        $subject = match($this->statusAction) {
            'accepted' => 'Confirmation de votre rendez-vous',
            'rejected' => 'Annulation de votre rendez-vous par le médecin',
            'cancelled' => 'Confirmation d\'annulation de votre rendez-vous',
            default => 'Mise à jour de votre rendez-vous'
        };

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.appointment-status',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
