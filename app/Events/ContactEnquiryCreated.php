<?php

namespace App\Events;

use App\Models\ContactEnquiry;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired once a contact enquiry has been persisted.
 *
 * Future listeners (analytics, Slack, in-app notifications, CRM sync...)
 * can subscribe without touching the controller.
 */
class ContactEnquiryCreated implements ShouldDispatchAfterCommit
{
    use Dispatchable, SerializesModels;

    public function __construct(public ContactEnquiry $enquiry)
    {
        //
    }
}
