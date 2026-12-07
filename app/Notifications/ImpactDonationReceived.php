<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ProjectContribution;

class ImpactDonationReceived extends Notification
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
            ->subject('Donation received – ' . $project->title)
            ->greeting('Thank you!')
            ->line('We have received your donation of ₦' . number_format($this->contribution->amount, 2) . ' to "' . $project->title . '".')
            ->line('It is currently pending confirmation. You will get another email once it is confirmed.')
            ->action('View Cause', route('impact.show', $project->slug));
    }
}