<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Class MailpitTest
 * * Used to verify the local SMTP connection to Mailpit on Arch Linux.
 * * @package App\Mail
 */
class MailpitTest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Arch Linux Mailpit Test')
                    ->html('<h1>Systemd service is working!</h1>');
    }
}