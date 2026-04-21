<?php

namespace App\Mail;

use App\Models\Attestation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AttestationSubmittedToHOD extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Attestation $attestation, public string $hodEmail)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: [$this->hodEmail],
            subject: 'New Attestation Awaiting Your Review - Kaduna Electric',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'attestations.emails.submitted-to-hod',
            with: [
                'employeeName' => $this->attestation->employee_name,
                'department' => $this->attestation->department->name,
                'designation' => $this->attestation->designation ?: 'N/A',
                'submittedDate' => $this->attestation->created_at->format('M d, Y h:i A'),
                'attestationId' => $this->attestation->id,
            ],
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
