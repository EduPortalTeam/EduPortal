<?php

namespace App\Http\Requests;

use App\Enums\EnquiryCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactEnquiryRequest extends FormRequest
{
    /**
     * Non-JS fallback: send validation errors back to the contact section.
     */
    protected $redirect = '/#contact';

    /**
     * The public contact form is open to guests and signed-in users alike.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalise input before validation: strip tags and collapse whitespace
     * on single-line fields (also blocks header injection via newlines).
     */
    protected function prepareForValidation(): void
    {
        $clean = fn (mixed $value): ?string => is_string($value)
            ? trim(preg_replace('/\s+/u', ' ', strip_tags($value)) ?? '')
            : null;

        $this->merge([
            'name' => $clean($this->input('name')),
            'email' => is_string($this->input('email')) ? strtolower(trim($this->input('email'))) : null,
            'phone' => $clean($this->input('phone')) ?: null,
            'subject' => $clean($this->input('subject')),
            'message' => is_string($this->input('message'))
                ? trim(strip_tags(str_replace("\r\n", "\n", $this->input('message'))))
                : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s().-]{6,18}$/'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'category' => ['required', 'string', Rule::enum(EnquiryCategory::class)],
            'message' => ['required', 'string', 'min:10', 'max:5000'],

            // Spam-protection fields are checked by SpamGuard, not here,
            // so bots receive no hint about which rule they tripped.
            'website' => ['nullable', 'string', 'max:255'],
            'form_token' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number (digits, spaces, + - ( ) allowed).',
            'category.required' => 'Please select a category.',
            'message.min' => 'Please write at least 10 characters so we can help you properly.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'full name',
            'email' => 'email address',
        ];
    }
}
