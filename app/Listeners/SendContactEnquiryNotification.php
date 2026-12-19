<?php

namespace App\Listeners;

use App\Events\ContactEnquiryCreated;
use App\Mail\ContactEnquiryReceived;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

/**
 * Notifies the EduPortal team about a new enquiry.
 */
class SendContactEnquiryNotification implements ShouldQueue
{
    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [30, 120];

    public bool $afterCommit = true;

    public function handle(ContactEnquiryCreated $event): void
    {
        $recipients = config('contact.admin_emails') ?: [config('mail.from.address')];

        Mail::to($recipients)->send(new ContactEnquiryReceived($event->enquiry));
    }
}
