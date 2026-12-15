<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationReceipt extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * The user whose joining donation was received.
     */
    public $user;

    /**
     * The approver/verifier who confirmed the payment.
     */
    public $verifier;

    public function __construct(User $user, ?User $verifier = null)
    {
        $this->user = $user;
        $this->verifier = $verifier;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.donation_from.address', env('DONATION_MAIL_FROM_ADDRESS', 'donation@hforg.in')),
                config('mail.donation_from.name', env('DONATION_MAIL_FROM_NAME', 'Humanity Foundation - Donations'))
            ),
            subject: 'Donation Receipt - Humanity Foundation',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.donation_receipt',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
