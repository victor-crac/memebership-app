<?php

// app/Notifications/AdminCompanyPendingNotification.php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminCompanyPendingNotification extends Notification implements ShouldQueue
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
        $url = route('admin.user-approvals'); // Or create a specific company approval route

        return (new MailMessage)
            ->subject('New Company Registration Pending Approval')
            ->greeting('Hello Admin,')
            ->line('A new company registration has been submitted and requires your review.')
            ->line('**Company Name:** ' . $this->company->name)
            ->line('**Submitted by:** ' . $this->company->user->name . ' (' . $this->company->user->email . ')')
            ->line('**Submitted at:** ' . $this->company->submitted_at->format('F j, Y \a\t g:i A'))
            ->action('Review Company', $url)
            ->line('Please review and approve or reject this application at your earliest convenience.')
            ->salutation('Best regards, AIMS System');
    }
}