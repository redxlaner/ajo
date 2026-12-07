<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ProjectContribution;

class ImpactDonationConfirmed extends Notification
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
            ->subject('Your donation has been confirmed')
            ->greeting('Thank you for your support!')
            ->line('Your donation of ₦' . number_format($this->contribution->amount, 2) . ' to "' . $project->title . '" has been confirmed.')
            ->line('Your name will now appear in the public donor feed.')
            ->action('View Cause', route('impact.show', $project->slug));
    }
}