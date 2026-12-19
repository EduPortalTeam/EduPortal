<x-mail::message>
# New contact enquiry

**Reference:** {{ $enquiry->reference }}
**Category:** {{ $enquiry->category->label() }}
**Status:** {{ $enquiry->status->label() }}
**Received:** {{ $enquiry->created_at->toDayDateTimeString() }}
<x-mail::panel>
**From:** {{ $enquiry->name }} ({{ $enquiry->email }})
**Phone:** {{ $enquiry->phone ?: 'Not provided' }}
**Subject:** {{ $enquiry->subject }}
</x-mail::panel>
{{ $enquiry->message }}
Reply to this email to respond directly to {{ $enquiry->name }}.
{{ config('app.name') }}
</x-mail::message>
