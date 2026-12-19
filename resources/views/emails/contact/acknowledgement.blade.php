<x-mail::message>
# Thank you for contacting {{ config('app.name') }}

Hi {{ $enquiry->name }},

We have received your message and our team will get back to you as soon as possible.

<x-mail::panel>
**Reference number:** {{ $enquiry->reference }}
**Subject:** {{ $enquiry->subject }}
**Category:** {{ $enquiry->category->label() }}
</x-mail::panel>
Please quote the reference number if you write to us about this enquiry.
Regards,
The {{ config('app.name') }} Team
</x-mail::message>
