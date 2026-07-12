<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\SupplierProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupplierProfile>
 */
class SupplierProfileFactory extends Factory
{
    public function definition(): array
    {
        $entityType = fake()->randomElement(['individual', 'company']);

        return [
            'user_id' => User::factory()->supplier(),
            'company_name' => $entityType === 'company' ? fake()->company() : fake()->name(),
            'entity_type' => $entityType,
            'commercial_registration' => $entityType === 'company' ? fake()->numerify('CR-#######') : null,
            'national_id' => fake()->numerify('##########'),
            'address' => fake()->address(),
            'website' => fake()->optional()->url(),
            'category_id' => Category::factory(),
            'verification_status' => 'not_submitted',
            'rejection_reason' => null,
            'verified_at' => null,
            'average_rating' => 0,
            'total_evaluations' => 0,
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

    public function withRating(): static
    {
        return $this->state(fn (array $attributes) => [
            'average_rating' => fake()->randomFloat(2, 1, 5),
            'total_evaluations' => fake()->numberBetween(1, 50),
        ]);
    }
}
