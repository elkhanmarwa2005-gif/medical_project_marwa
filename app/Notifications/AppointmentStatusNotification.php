<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentStatusNotification extends Notification implements ShouldQueue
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
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = __("appointments.status.{$this->status}");
        $url = url('/appointments');
        
        $message = (new MailMessage)
                    ->subject(__('notification.subject'))
                    ->greeting(__('notification.greeting') . ' ' . ($notifiable->name ?? '') . ',');
                    
        if ($notifiable->isDoctor()) {
            $message->line(__('notification.patient_cancelled', [
                'patient' => $this->appointment->patient->name,
                'date' => $this->appointment->date_rdv->format('d/m/Y H:i')
            ]));
        } else {
            $message->line(__('notification.status_updated', [
                'date' => $this->appointment->date_rdv->format('d/m/Y H:i'),
                'status' => $statusLabel
            ]));
        }

        return $message->action(__('notification.action'), $url)
                       ->line(__('notification.thanks'));
    }

    public function toArray(object $notifiable): array
    {
        $statusLabel = __("appointments.status.{$this->status}");
        
        if ($notifiable->isDoctor()) {
            $message = __('notification.patient_cancelled', [
                'patient' => $this->appointment->patient->name,
                'date' => $this->appointment->date_rdv->format('d/m/Y H:i')
            ]);
        } else {
            $message = __('notification.status_updated', [
                'date' => $this->appointment->date_rdv->format('d/m/Y H:i'),
                'status' => $statusLabel
            ]);
        }

        return [
            'appointment_id' => $this->appointment->id,
            'status' => $this->status,
            'message' => $message,
        ];
    }
}
