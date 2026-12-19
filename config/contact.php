<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Staff notification recipients
    |--------------------------------------------------------------------------
    | Comma separated list. Falls back to MAIL_FROM_ADDRESS when empty.
    */
    'admin_emails' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('CONTACT_ADMIN_EMAIL', ''))
    ))),

    /*
    |--------------------------------------------------------------------------
    | Acknowledgement email to the person who submitted the enquiry
    |--------------------------------------------------------------------------
    */
    'send_acknowledgement' => (bool) env('CONTACT_SEND_ACKNOWLEDGEMENT', true),

    /*
    |--------------------------------------------------------------------------
    | Rate limiting (see AppServiceProvider::configureRateLimiting)
    |--------------------------------------------------------------------------
    */
    'rate_limit' => [
        'per_minute' => (int) env('CONTACT_RATE_PER_MINUTE', 2),
        'per_hour' => (int) env('CONTACT_RATE_PER_HOUR', 5),
        'per_email_per_day' => (int) env('CONTACT_RATE_PER_EMAIL_DAILY', 3),
    ],

    /*
    |--------------------------------------------------------------------------
    | Spam protection
    |--------------------------------------------------------------------------
    */
    'spam' => [
        // Name of the hidden honeypot input. Real users never fill it in.
        'honeypot_field' => 'website',

        // Submissions faster than this (seconds after page render) are bots.
        'min_seconds' => (int) env('CONTACT_MIN_SECONDS', 3),

        // Signed render-timestamp older than this is considered expired.
        'max_age_seconds' => (int) env('CONTACT_MAX_AGE_SECONDS', 60 * 60 * 24),

        // Maximum URLs allowed inside the message body.
        'max_links' => (int) env('CONTACT_MAX_LINKS', 2),

        // Identical email+message within this many minutes is a duplicate.
        'duplicate_window_minutes' => (int) env('CONTACT_DUPLICATE_WINDOW', 10),
    ],

];
