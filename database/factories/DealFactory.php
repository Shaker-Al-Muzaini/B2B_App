<?php

namespace Database\Factories;

use App\Models\Deal;
use App\Models\Offer;
use App\Models\Request;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Deal>
 */
class DealFactory extends Factory
{
    public function definition(): array
    {
        // نبني request + offer فعليًا هون (مش lazy) عشان نضمن تطابق
        // buyer_profile_id / supplier_profile_id مع الـ request والـ offer المرتبطين،
        // بدل ما نولّد قيم عشوائية غير متّسقة.
        $request = Request::factory()->published()->create();
        $offer = Offer::factory()->for($request)->accepted()->create();

        return [
            'reference_no' => 'DEAL-'.fake()->unique()->numerify('######'),
            'request_id' => $request->id,
            'offer_id' => $offer->id,
            'buyer_profile_id' => $request->buyer_profile_id,
            'supplier_profile_id' => $offer->supplier_profile_id,
            'final_price' => $offer->price,
            'final_duration_days' => $offer->duration_days,
            'status' => 'awaiting_contract',
            'started_at' => null,
            'delivered_at' => null,
            'completed_at' => null,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
            'started_at' => now()->subDays(10),
            'delivered_at' => now(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'started_at' => now()->subDays(15),
            'delivered_at' => now()->subDays(2),
            'completed_at' => now(),
        ]);
    }

    public function disputed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'disputed',
            'started_at' => now()->subDays(10),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'cancelled']);
    }
}
