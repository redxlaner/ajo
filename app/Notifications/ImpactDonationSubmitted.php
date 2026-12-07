<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ProjectContribution;

class ImpactDonationSubmitted extends Notification
{
    use Queueable;

    public function __construct(public ProjectContribution $contribution)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $project = $this->contribution->project;
        $name = $this->contribution->is_anonymous ? 'Anonymous' : ($this->contribution->donor_name ?? 'A donor');

        return (new MailMessage)
            ->subject('New Impact Donation – ' . $project->title)
            ->greeting('New donation received')
            ->line($name . ' donated ₦' . number_format($this->contribution->amount, 2) . ' to "' . $project->title . '".')
            ->action('View Cause', route('impact.show', $project->slug))
            ->line('Please review and confirm or reject the donation.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'New donation of ₦' . number_format($this->contribution->amount, 2) . ' to ' . $this->contribution->project->title,
            'url' => route('impact.show', $this->contribution->project->slug),
        ];
    }
}