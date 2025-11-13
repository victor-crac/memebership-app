<?php

// app/Notifications/UserApprovedRegisterCompanyNotification.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class UserApprovedRegisterCompanyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        // Create a signed URL that expires in 7 days
        $url = URL::temporarySignedRoute(
            'company.register',
            now()->addDays(7)
        );

        return (new MailMessage)
            ->subject('Welcome to AIMS! Register Your Company')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Congratulations! Your account has been approved.')
            ->line('To complete your registration and gain full access to the platform, please register your company by clicking the button below.')
            ->action('Register Your Company', $url)
            ->line('This link will expire in 7 days.')
            ->line('Once your company is approved by our admin team, you will have full access to all features.')
            ->line('Thank you for joining AIMS!')
            ->salutation('Best regards, The AIMS Team');
    }
}