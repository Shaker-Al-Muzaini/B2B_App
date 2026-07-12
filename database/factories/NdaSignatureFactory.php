<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\NdaSignature;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NdaSignature>
 */
class NdaSignatureFactory extends Factory
{
    public function definition(): array
    {
        return [
            'contract_id' => Contract::factory()->nda(),
            'user_id' => User::factory(),
            'signature_image_path' => 'signatures/'.fake()->uuid().'.png',
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'signed_at' => now(),
        ];
    }
}
