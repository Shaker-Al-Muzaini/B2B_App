<?php

namespace Database\Factories;

use App\Models\SupplierDocument;
use App\Models\SupplierProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupplierDocument>
 */
class SupplierDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_profile_id' => SupplierProfile::factory(),
            'type' => fake()->randomElement(['commercial_registration', 'national_id', 'tax_certificate', 'other']),
            'file_path' => 'documents/'.fake()->uuid().'.pdf',
            'original_name' => fake()->word().'.pdf',
            'file_size' => fake()->numberBetween(50_000, 5_000_000),
            'status' => 'pending',
            'rejection_reason' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'reviewed_at' => now(),
            'rejection_reason' => fake()->sentence(),
        ]);
    }
}
