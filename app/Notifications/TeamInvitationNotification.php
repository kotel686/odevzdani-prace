<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Notification sent to a user when they are invited to join a team/customer organization.
 */
class TeamInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param string $token        The unique invitation token.
     * @param string $customerName The name of the inviting organization.
     * @param string $role         The role being offered ('admin' or 'member').
     */
    public function __construct(
        public string $token,
        public string $customerName,
        public string $role
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $acceptUrl = route('team.invitation.accept', ['token' => $this->token]);

        $fromAddress = config('mail.from.address') ?: 'noreply@' . (parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost');
        $fromName = config('mail.from.name') ?: config('app.name', 'Laravel');

        return (new MailMessage)
            ->from($fromAddress, $fromName)
            ->subject(__('emails.team_invitation_subject', ['team' => $this->customerName]))
            ->greeting(__('emails.greeting', ['name' => '']))
            ->line(__('emails.team_invitation_body', [
                'team' => $this->customerName,
                'role' => $this->role,
            ]))
            ->action(__('emails.team_invitation_action'), $acceptUrl)
            ->line(__('emails.team_invitation_footer'));
    }
}
