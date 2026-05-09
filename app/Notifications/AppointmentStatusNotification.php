<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentStatusNotification extends Notification
{
    use Queueable;

    protected $appointment;
    protected $status;

    public function __construct($appointment, $status)
    {
        $this->appointment = $appointment;
        $this->status = $status;
    }

    public function via(object $notifiable): array
    {
        return ['database']; // Keeping it strictly database for real-time badge
    }

    public function toArray(object $notifiable): array
    {
        $statusLabel = __("appointments.status.{$this->status}");
        
        $message = "Le rendez-vous du {$this->appointment->date_rdv->format('d/m/Y H:i')} est maintenant : {$statusLabel}.";
        
        if ($notifiable->isMedecin()) {
            $message = "Le patient {$this->appointment->patient->name} a annulé son rendez-vous du {$this->appointment->date_rdv->format('d/m/Y H:i')}.";
        }

        return [
            'appointment_id' => $this->appointment->id,
            'status' => $this->status,
            'message' => $message,
        ];
    }
}
