<?php

namespace App\Http\Controllers;

use App\Events\ContactEnquiryCreated;
use App\Http\Requests\StoreContactEnquiryRequest;
use App\Models\ContactEnquiry;
use App\Services\Contact\SpamGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactEnquiryController extends Controller
{
    public function __construct(private SpamGuard $spamGuard)
    {
        //
    }

    /**
     * POST /contact
     *
     * Serves both the AJAX form (JSON) and a plain form post (redirect).
     */
    public function store(StoreContactEnquiryRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        [$verdict, $reason] = $this->spamGuard->inspect($request, $data);

        if ($verdict !== SpamGuard::PASS) {
            Log::info('Contact enquiry flagged', [
                'verdict' => $verdict,
                'reason' => $reason,
                'ip' => $request->ip(),
            ]);

            return match ($verdict) {
                SpamGuard::REJECT => $this->failure(
                    $request,
                    'Your session has expired. Please refresh the page and try again.',
                    419,
                ),
                // Bots (and double-clicks) get the same success response so
                // they learn nothing, but nothing is stored or e-mailed.
                default => $this->success($request, null),
            };
        }

        try {
            $enquiry = ContactEnquiry::create([
                'user_id' => $request->user()?->getKey(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'subject' => $data['subject'],
                'category' => $data['category'],
                'message' => $data['message'],
                'meta' => ['source' => 'homepage_contact_form'],
                'ip_address' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
            ]);
        } catch (Throwable $e) {
            report($e);

            return $this->failure(
                $request,
                'We could not save your message right now. Please try again in a few minutes.',
                500,
            );
        }

        // The enquiry is already saved; a notification problem must never
        // turn into an error for the visitor. Mail is queued by listeners.
        try {
            ContactEnquiryCreated::dispatch($enquiry);
        } catch (Throwable $e) {
            report($e);
        }

        return $this->success($request, $enquiry);
    }

    private function success(Request $request, ?ContactEnquiry $enquiry): JsonResponse|RedirectResponse
    {
        $message = 'Thank you! Your message has been received and we will get back to you soon.';
        $reference = $enquiry?->reference;

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'reference' => $reference,
            ], 201);
        }

        return redirect()->to(url('/').'#contact')
            ->with('contact_success', $message)
            ->with('contact_reference', $reference);
    }

    private function failure(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => $message], $status);
        }

        return redirect()->to(url('/').'#contact')
            ->withInput($request->except('form_token', 'website'))
            ->with('contact_error', $message);
    }
}
