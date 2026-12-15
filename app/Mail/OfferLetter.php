<?php

namespace App\Mail;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class OfferLetter extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * The user receiving the offer letter.
     */
    public $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                env('WELCOME_MAIL_FROM_ADDRESS', 'welcome@hforg.in'),
                env('WELCOME_MAIL_FROM_NAME', 'Humanity Foundation - Welcome')
            ),
            subject: 'Your Offer Letter - Humanity Foundation',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.offer_letter',
        );
    }

    /**
     * Get the attachments for the message (Offer Letter PDF).
     */
    public function attachments(): array
    {
        try {
            $pdf = Pdf::loadView('users.joining_letter_pdf', [
                'user' => $this->user,
                'is_pdf' => true,
            ]);
            $pdf->setPaper('a4', 'portrait');

            $fileName = 'Offer_Letter_' . ($this->user->employee_id ?? 'member') . '.pdf';

            return [
                Attachment::fromData(fn () => $pdf->output(), $fileName)
                    ->withMime('application/pdf'),
            ];
        } catch (\Exception $e) {
            Log::error('OfferLetter PDF generation failed for user ' . $this->user->id . ': ' . $e->getMessage());
            return [];
        }
    }
}
