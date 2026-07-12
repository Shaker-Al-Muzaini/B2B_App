<?php

namespace Database\Factories;

use App\Models\Offer;
use App\Models\Request;
use App\Models\SupplierProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Offer>
 */
class OfferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'request_id' => Request::factory()->published(),
            'supplier_profile_id' => SupplierProfile::factory()->approved(),
            'price' => fake()->randomFloat(2, 500, 15000),
            'duration_days' => fake()->numberBetween(1, 90),
            'notes' => fake()->optional()->paragraph(),
            'attachments' => null,
            'status' => 'pending',
            'responded_at' => null,
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'accepted',
            'responded_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'responded_at' => now(),
        ]);
    }

    public function withdrawn(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'withdrawn',
            'responded_at' => now(),
        ]);
    }
}
