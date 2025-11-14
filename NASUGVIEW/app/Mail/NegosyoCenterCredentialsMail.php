<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NegosyoCenterCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $appName;
    public string $loginUrl;
    public string $recipientName;
    public string $email;         // login email to show
    public string $passwordPlain;

    /**
     * Create a new message instance.
     */
    public function __construct(
        string $appName,
        string $loginUrl,
        string $recipientName,
        string $email,
        string $passwordPlain,

    ) {
        $this->appName       = $appName;
        $this->loginUrl      = $loginUrl;
        $this->recipientName = $recipientName;
        $this->email         = $email;
        $this->passwordPlain = $passwordPlain;

    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Nasugview Account Credentials')
            ->markdown('admin.email.credentials') // resources/views/email/credentials.blade.php
            ->with([
                'appName'       => $this->appName,
                'loginUrl'      => $this->loginUrl,
                'recipientName' => $this->recipientName,
                'email'         => $this->email,
                'passwordPlain' => $this->passwordPlain,
            ]);
    }
}
