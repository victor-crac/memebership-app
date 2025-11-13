<?php

// app/Notifications/CompanyApprovedNotification.php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CompanyApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $company;

    public function __construct(Company $company)
    {
        $this->company = $company;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🎉 Company Approved - Welcome to AIMS!')
            ->greeting('Congratulations ' . $notifiable->name . '!')
            ->line('Great news! Your company **' . $this->company->name . '** has been approved.')
            ->line('You now have full access to all features of the AIMS platform.')
            ->action('Go to Dashboard', url('/dashboard'))
            ->line('If you have any questions or need assistance, please don\'t hesitate to contact our support team.')
            ->line('Welcome aboard!')
            ->salutation('Best regards, The AIMS Team');
    }
}
