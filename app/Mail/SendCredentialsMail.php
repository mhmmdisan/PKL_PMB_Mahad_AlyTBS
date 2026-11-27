<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nama;
    public $email;
    // public $password;
    public $alumni_tbs;
    public $biaya_uang_gedung;

    /**
     * Create a new message instance.
     */
    public function __construct($nama, $email, $alumni_tbs, $biaya_uang_gedung)
    {
        $this->nama = $nama;
        $this->email = $email;
        // $this->password = $password;
        $this->alumni_tbs = $alumni_tbs;
        $this->biaya_uang_gedung = $biaya_uang_gedung;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Registrasi Pendaftaran Online Ma'had Aly (Biaya Pendaftaran dan Akun PMB)",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.send-credentials-mail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
