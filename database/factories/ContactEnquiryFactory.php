<?php

namespace Database\Factories;

use App\Enums\EnquiryCategory;
use App\Enums\EnquiryStatus;
use App\Models\ContactEnquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactEnquiry>
 */
class ContactEnquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('+91 ##########'),
            'subject' => fake()->sentence(4),
            'category' => fake()->randomElement(EnquiryCategory::cases()),
            'message' => fake()->paragraph(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => 'PHPUnit',
        ];
    }

    public function status(EnquiryStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
