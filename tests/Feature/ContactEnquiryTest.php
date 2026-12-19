<?php

namespace Tests\Feature;

use App\Enums\EnquiryStatus;
use App\Events\ContactEnquiryCreated;
use App\Mail\ContactEnquiryAcknowledgement;
use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use App\Models\User;
use App\Services\Contact\SpamGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactEnquiryTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void
{
    parent::setUp();

    config([
        'contact.rate_limit.per_minute' => 2,
        'contact.rate_limit.per_hour' => 5,
        'contact.rate_limit.per_email_per_day' => 3,
    ]);
}
    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Asha Rao',
            'email' => 'asha@example.com',
            'phone' => '+91 98765 43210',
            'subject' => 'Admission details',
            'category' => 'school_enquiry',
            'message' => 'I would like to know about admissions for next year.',
            'website' => '',
            // Rendered 10 seconds ago.
            'form_token' => $this->tokenIssuedSecondsAgo(10),
        ], $overrides);
    }

    private function tokenIssuedSecondsAgo(int $seconds): string
    {
        return Crypt::encryptString((string) (now()->getTimestamp() - $seconds));
    }

    private function submit(array $overrides = [])
    {
        return $this->postJson('/contact', $this->payload($overrides));
    }

    public function test_homepage_still_loads_with_the_contact_form(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSee('name="form_token"', false)
            ->assertSee(route('contact.store'), false);
    }

    public function test_valid_enquiry_is_saved_and_emails_are_sent(): void
    {
        Mail::fake();

        $response = $this->submit();

        $response->assertCreated()->assertJsonPath('success', true);

        $enquiry = ContactEnquiry::firstOrFail();
        $this->assertMatchesRegularExpression('/^EP-\d{8}-[A-Z0-9]{6}$/', $enquiry->reference);
        $this->assertSame($enquiry->reference, $response->json('reference'));
        $this->assertSame(EnquiryStatus::New, $enquiry->status);
        $this->assertNull($enquiry->user_id);
        $this->assertNull($enquiry->assigned_to);
        $this->assertNull($enquiry->admin_notes);

        Mail::assertSent(ContactEnquiryReceived::class);
        Mail::assertSent(
            ContactEnquiryAcknowledgement::class,
            fn ($mail) => $mail->hasTo('asha@example.com')
        );
        $this->assertNotNull($enquiry->fresh()->acknowledged_at);
    }

    public function test_event_is_dispatched(): void
    {
        Event::fake([ContactEnquiryCreated::class]);

        $this->submit()->assertCreated();

        Event::assertDispatched(ContactEnquiryCreated::class);
    }

    public function test_authenticated_user_is_linked_to_the_enquiry(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/contact', $this->payload())->assertCreated();

        $this->assertSame($user->id, ContactEnquiry::firstOrFail()->user_id);
        $this->assertCount(1, $user->contactEnquiries);
    }

    public function test_validation_errors_are_returned_as_json(): void
    {
        $this->submit([
            'name' => '',
            'email' => 'not-an-email',
            'phone' => 'abc',
            'subject' => '',
            'category' => 'bogus',
            'message' => 'short',
        ])->assertStatus(422)->assertJsonValidationErrors([
            'name', 'email', 'phone', 'subject', 'category', 'message',
        ]);

        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    public function test_html_is_stripped_from_input(): void
    {
        Mail::fake();

        $this->submit(['name' => '<b>Asha</b> Rao', 'subject' => "Hello\r\nBcc: x@y.com"])->assertCreated();

        $enquiry = ContactEnquiry::firstOrFail();
        $this->assertSame('Asha Rao', $enquiry->name);
        $this->assertStringNotContainsString("\n", $enquiry->subject);
    }

    public function test_honeypot_submissions_are_silently_dropped(): void
    {
        Mail::fake();

        $this->submit(['website' => 'http://spam.test'])->assertCreated();

        $this->assertDatabaseCount('contact_enquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_too_fast_submissions_are_silently_dropped(): void
    {
        $this->submit(['form_token' => SpamGuard::issueToken()])->assertCreated();

        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    public function test_missing_or_forged_token_is_rejected(): void
    {
        $this->submit(['form_token' => ''])->assertStatus(419);
        $this->submit(['form_token' => 'forged'])->assertStatus(419);

        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    public function test_link_flooding_is_dropped(): void
    {
        $this->submit([
            'message' => 'Buy now http://a.test http://b.test http://c.test thanks',
        ])->assertCreated();

        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    public function test_duplicate_submissions_are_stored_once(): void
    {
        Mail::fake();

        $this->submit()->assertCreated();
        $this->submit()->assertCreated();

        $this->assertDatabaseCount('contact_enquiries', 1);
    }

    public function test_requests_are_rate_limited_per_ip(): void
    {
        Mail::fake();

        $this->submit(['email' => 'one@example.com', 'message' => 'First message with enough text.'])->assertCreated();
        $this->submit(['email' => 'two@example.com', 'message' => 'Second message with enough text.'])->assertCreated();
        $this->submit(['email' => 'three@example.com', 'message' => 'Third message with enough text.'])
            ->assertStatus(429)
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('contact_enquiries', 2);
    }

    public function test_a_single_email_is_limited_per_day(): void
    {
        Mail::fake();

        foreach (range(1, 3) as $i) {
            $this->travel($i * 2)->minutes();
            $this->submit(['message' => "Message number {$i} with enough text."])->assertCreated();
        }

        $this->travel(10)->minutes();
        $this->submit(['message' => 'Message number 4 with enough text.'])->assertStatus(429);
    }

    public function test_database_failure_returns_a_friendly_500(): void
    {
        Mail::fake();
        $this->mock(SpamGuard::class, function ($mock) {
            $mock->shouldReceive('inspect')->andReturn([SpamGuard::PASS, null]);
        });
        ContactEnquiry::creating(fn () => throw new \RuntimeException('db down'));

        $this->submit()
            ->assertStatus(500)
            ->assertJsonPath('success', false);
    }

    public function test_plain_form_post_redirects_back_to_the_contact_section(): void
    {
        Mail::fake();

        $this->post('/contact', $this->payload())
            ->assertRedirect(url('/').'#contact')
            ->assertSessionHas('contact_success');

        $this->post('/contact', $this->payload(['name' => '']))
            ->assertRedirect('/#contact')
            ->assertSessionHasErrors('name');
    }

    public function test_workflow_helpers_and_relationships(): void
    {
        $staff = User::factory()->create();
        $enquiry = ContactEnquiry::factory()->create();

        $this->assertSame(EnquiryStatus::New, $enquiry->fresh()->status);

        $enquiry->assignTo($staff);
        $this->assertSame(EnquiryStatus::InProgress, $enquiry->fresh()->status);
        $this->assertTrue($enquiry->assignee->is($staff));
        $this->assertCount(1, $staff->assignedEnquiries);

        $enquiry->transitionTo(EnquiryStatus::Resolved);
        $this->assertNotNull($enquiry->fresh()->resolved_at);

        $enquiry->transitionTo(EnquiryStatus::Closed);
        $this->assertNotNull($enquiry->fresh()->closed_at);

        $this->assertSame(0, ContactEnquiry::open()->count());
    }
}
