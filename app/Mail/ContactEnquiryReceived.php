<?php

namespace App\Mail;

use App\Models\ContactEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Internal notification sent to the EduPortal team.
 */
class ContactEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactEnquiry $enquiry)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            // Reply goes straight to the person who wrote in.
            replyTo: [new Address($this->enquiry->email, $this->enquiry->name)],
            subject: "[{$this->enquiry->reference}] New enquiry: {$this->enquiry->subject}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contact.received',
            with: ['enquiry' => $this->enquiry],
        );
    }
}
