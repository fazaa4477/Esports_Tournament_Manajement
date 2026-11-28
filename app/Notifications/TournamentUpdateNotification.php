<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TournamentUpdateNotification extends Notification
{
    use Queueable;

    public function __construct(public string $event, public Registration $registration, public ?string $reason = null) {}

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'event' => $this->event, 'registration_id' => $this->registration->id,
            'invoice_code' => $this->registration->invoice_code,
            'tournament' => $this->registration->tournament?->title,
            'reason' => $this->reason,
            'url' => $notifiable->isOrganizer()
                ? route('organizer.payments',['registration'=>$this->registration->id])
                : route('captain.payments',['registration'=>$this->registration->id]),
        ];
    }
}
