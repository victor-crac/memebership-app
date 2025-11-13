<?php

// app/Notifications/CompanyRejectedNotification.php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CompanyRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $company;
    public $reason;

    public function __construct(Company $company, $reason)
    {
        $this->company = $company;
        $this->reason = $reason;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Company Registration Update')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Thank you for submitting your company registration for **' . $this->company->name . '**.')
            ->line('Unfortunately, we are unable to approve your application at this time.')
            ->line('**Reason:** ' . $this->reason)
            ->line('If you believe this was an error or would like to discuss this decision, please contact our support team.')
            ->line('You may also resubmit your application with the necessary corrections.')
            ->action('Contact Support', url('/contact'))
            ->salutation('Best regards, The AIMS Team');
    }
}