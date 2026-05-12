<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentCreatedNotification extends Notification implements ShouldQueue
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
                    ->subject(__('notification.new_appointment_request'))
                    ->greeting(__('notification.greeting'))
                    ->line(__('notification.appointment_created_line', [
                        'patient' => $this->appointment->patient->name,
                        'date' => $this->appointment->date_rdv->format('d/m/Y H:i')
                    ]))
                    ->action(__('notification.action'), route('dashboard'))
                    ->line(__('notification.thanks'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'title' => __('notification.new_appointment_request'),
            'message' => __('notification.appointment_created_line', [
                'patient' => $this->appointment->patient->name,
                'date' => $this->appointment->date_rdv->format('d/m/Y H:i')
            ]),
            'status' => 'pending',
            'icon' => 'fa-calendar-plus',
            'color' => 'yellow'
        ];
    }
}
