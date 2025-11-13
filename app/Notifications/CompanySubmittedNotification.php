<?php


// app/Notifications/CompanySubmittedNotification.php
namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CompanySubmittedNotification extends Notification implements ShouldQueue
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
            ->subject('Company Registration Submitted Successfully')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Thank you for submitting your company registration for **' . $this->company->name . '**.')
            ->line('Your application is now under review by our admin team.')
            ->line('We will notify you via email once your company has been approved or if we need any additional information.')
            ->line('This process typically takes 3-5 business days.')
            ->line('Thank you for your patience!')
            ->salutation('Best regards, The AIMS Team');
    }
}