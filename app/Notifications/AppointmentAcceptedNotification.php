<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentAcceptedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject(__('notification.appointment_accepted'))
                    ->greeting(__('notification.greeting'))
                    ->line(__('notification.appointment_accepted_line', [
                        'doctor' => $this->appointment->doctor->name,
                        'date' => $this->appointment->date_rdv->format('d/m/Y H:i')
                    ]))
                    ->action(__('notification.action'), route('dashboard'))
                    ->line(__('notification.thanks'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'title' => __('notification.appointment_accepted'),
            'message' => __('notification.appointment_accepted_line', [
                'doctor' => $this->appointment->doctor->name,
                'date' => $this->appointment->date_rdv->format('d/m/Y H:i')
            ]),
            'status' => 'accepted',
            'icon' => 'fa-check-circle',
            'color' => 'green'
        ];
    }
}
