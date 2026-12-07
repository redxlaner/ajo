<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ProjectContribution;

class ImpactDonationRejected extends Notification
{
    use Queueable;

    public function __construct(public ProjectContribution $contribution)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $project = $this->contribution->project;

        return (new MailMessage)
            ->subject('Donation update – ' . $project->title)
            ->greeting('Hello')
            ->line('Your donation of ₦' . number_format($this->contribution->amount, 2) . ' to "' . $project->title . '" was not confirmed.')
            ->line('If you believe this is a mistake, please contact the organiser.');
    }
}