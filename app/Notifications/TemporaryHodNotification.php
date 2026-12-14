<?php

namespace App\Notifications;

use App\Models\National\Eregistry\HodAppointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TemporaryHodNotification extends Notification implements ShouldQueue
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
            ->line('You have been appointed temporary HOD of your division.')
            ->line('Division: ' . $division->name);
    }

    public function toArray(object $notifiable): array
    {
        // $file = $this->appointment->file;

        return [
            'type' => 'file_pending_review',
            'title' => 'File pending your review',
            'message' => 'A circulated file is pending your review.',
            'file_id' => $file->id,
            'file_appointment_id' => $this->appointment->id,
            'from_ministry' => $file->organisation?->name,
            'subject' => $file->subject,
            'url' => route('registry.files.show', 
                           $this->appointment->file),
        ];
    }
}