<?php

namespace App\Listeners;

use App\Events\ContactEnquiryCreated;
use App\Mail\ContactEnquiryAcknowledgement;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

/**
 * Sends the "we received your message" email to the person who enquired.
 */
class SendContactEnquiryAcknowledgement implements ShouldQueue
{
    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [30, 120];

    public bool $afterCommit = true;

    public function handle(ContactEnquiryCreated $event): void
    {
        if (! config('contact.send_acknowledgement')) {
            return;
        }

        $enquiry = $event->enquiry;

        // Already acknowledged (e.g. the job was retried after a late failure).
        if ($enquiry->acknowledged_at !== null) {
            return;
        }

        Mail::to($enquiry->email, $enquiry->name)
            ->send(new ContactEnquiryAcknowledgement($enquiry));

        $enquiry->forceFill(['acknowledged_at' => now()])->saveQuietly();
    }
}
