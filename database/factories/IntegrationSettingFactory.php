<?php

namespace Database\Factories;

use App\Models\IntegrationSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IntegrationSetting>
 */
class IntegrationSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'service_type' => fake()->randomElement(['accounting', 'sms']),
            'provider_name' => fake()->company(),
            'api_key' => fake()->uuid(),
            'api_secret' => fake()->sha256(),
            'base_url' => fake()->url(),
            'additional_settings' => [
                'timeout' => 30,
                'retries' => 3,
            ],
            'environment' => 'sandbox',
            'is_active' => true,
            'last_synced_at' => null,
            'last_sync_status' => null,
            'last_sync_message' => null,
            'created_by' => null,
            'updated_by' => null,
        ];
    }

    public function production(): static
    {
        return $this->state(fn (array $attributes) => ['environment' => 'production']);
    }

    public function accounting(): static
    {
        return $this->state(fn (array $attributes) => ['service_type' => 'accounting']);
    }

    public function sms(): static
    {
        return $this->state(fn (array $attributes) => ['service_type' => 'sms']);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }

    public function syncFailed(): static
    {
        return $this->state(fn (array $attributes) => [
            'last_synced_at' => now(),
            'last_sync_status' => 'failed',
            'last_sync_message' => fake()->sentence(),
        ]);
    }

    public function syncSucceeded(): static
    {
        return $this->state(fn (array $attributes) => [
            'last_synced_at' => now(),
            'last_sync_status' => 'success',
            'last_sync_message' => null,
        ]);
    }
}
