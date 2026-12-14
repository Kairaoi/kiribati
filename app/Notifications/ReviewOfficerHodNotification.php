<?php

namespace App\Notifications;

use App\Models\National\Eregistry\HodAppointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewOfficerHodNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public HodAppointment $appointment
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $division = $this->appointment->division;

        return (new MailMessage)
            ->subject('Appointed Head of Division (HOD)')
            ->greeting('Mauri ' . $notifiable->first_name . ',')
            ->line('A temporary HOD is appointed for the division: ' . $division->name)
            ->line('Temporary HOD: ' . $this->appointment->officer->name)
            ->line('Start date: ' . $this->appointment->starts_at->format('d M Y'))
            ->line('End date: ' . $this->appointment->ends_at->format('d M Y'))
            ->line('Appointed by: ' . $this->appointment->appointedBy->name);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'A temporary HOD as been set for the division:',
            'division' => $this->appointment->division->name,
            'officer' => $this->appointment->officer->name,
        ];
    }
}