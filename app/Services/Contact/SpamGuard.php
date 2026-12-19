<?php

namespace App\Services\Contact;

use App\Models\ContactEnquiry;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

/**
 * Lightweight, dependency-free spam checks for the contact form.
 *
 * Layers: honeypot field, signed render-time token, link flooding and
 * duplicate-submission detection. Per-IP / per-email rate limiting is
 * handled separately by the "contact" rate limiter.
 */
class SpamGuard
{
    public const PASS = 'pass';

    /** Looks like a bot: pretend success, store nothing. */
    public const SILENT_DROP = 'silent_drop';

    /** Reject with a visible, user-friendly error. */
    public const REJECT = 'reject';

    /** Identical recent submission: acknowledge without storing twice. */
    public const DUPLICATE = 'duplicate';

    /**
     * Token embedded in the rendered form (signed by APP_KEY).
     */
    public static function issueToken(): string
    {
        return Crypt::encryptString((string) now()->getTimestamp());
    }

    /**
     * @param  array<string, mixed>  $data  validated payload
     * @return array{0: string, 1: string|null} [verdict, reason]
     */
    public function inspect(Request $request, array $data): array
    {
        $honeypot = (string) config('contact.spam.honeypot_field');

        if (filled($request->input($honeypot))) {
            return [self::SILENT_DROP, 'honeypot'];
        }

        $age = $this->tokenAge((string) $request->input('form_token'));

        if ($age === null) {
            return [self::REJECT, 'invalid_token'];
        }

        if ($age < (int) config('contact.spam.min_seconds')) {
            return [self::SILENT_DROP, 'too_fast'];
        }

        if ($age > (int) config('contact.spam.max_age_seconds')) {
            return [self::REJECT, 'expired_token'];
        }

        $links = preg_match_all('~(?:https?://|www\.)\S+~i', (string) $data['message']);

        if ($links > (int) config('contact.spam.max_links')) {
            return [self::SILENT_DROP, 'too_many_links'];
        }

        if ($this->isDuplicate($data)) {
            return [self::DUPLICATE, 'duplicate'];
        }

        return [self::PASS, null];
    }

    /**
     * Seconds since the form was rendered, or null for a missing/forged token.
     */
    private function tokenAge(string $token): ?int
    {
        if ($token === '') {
            return null;
        }

        try {
            $issuedAt = (int) Crypt::decryptString($token);
        } catch (DecryptException) {
            return null;
        }

        return max(0, now()->getTimestamp() - $issuedAt);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function isDuplicate(array $data): bool
    {
        return ContactEnquiry::query()
            ->where('email', $data['email'])
            ->where('message', $data['message'])
            ->where('created_at', '>=', now()->subMinutes((int) config('contact.spam.duplicate_window_minutes')))
            ->exists();
    }
}
