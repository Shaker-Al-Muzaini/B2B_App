<?php

namespace Database\Factories;

use App\Models\BuyerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BuyerProfile>
 */
class BuyerProfileFactory extends Factory
{
    public function definition(): array
    {
        $entityType = fake()->randomElement(['individual', 'company']);

        return [
            'user_id' => User::factory()->buyer(),
            'company_name' => $entityType === 'company' ? fake()->company() : null,
            'entity_type' => $entityType,
            'commercial_registration' => $entityType === 'company' ? fake()->numerify('CR-#######') : null,
            'national_id' => fake()->numerify('##########'),
            'address' => fake()->optional()->address(),
            'verification_status' => 'not_submitted',
            'rejection_reason' => null,
            'verified_at' => null,
            'total_requests' => 0,
            'total_deals_completed' => 0,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => 'approved',
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function pendingVerification(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => 'pending',
            'verified_at' => null,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => 'rejected',
            'verified_at' => null,
            'rejection_reason' => fake()->sentence(),
        ]);
    }
}
