<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Donation challan for public website donations (hforg.in/donate + Donate buttons).
 * Sent synchronously from donation@hforg.in via the donation_smtp mailer
 * right after the payment is verified (see PaymentFinalizerService).
 */
class PublicDonationReceipt extends Mailable
{
    public Donation $donation;

    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                env('DONATION_MAIL_FROM_ADDRESS', 'donation@hforg.in'),
                env('DONATION_MAIL_FROM_NAME', 'Humanity Foundation - Donations')
            ),
            subject: 'Donation Receipt (Challan) - Humanity Foundation'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.public_donation_receipt'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
