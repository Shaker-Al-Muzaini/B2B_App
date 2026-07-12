<?php

namespace Database\Factories;

use App\Models\Deal;
use App\Models\Evaluation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evaluation>
 */
class EvaluationFactory extends Factory
{
    public function definition(): array
    {
        $deal = Deal::factory()->completed()->create();

        return [
            'deal_id' => $deal->id,
            'buyer_profile_id' => $deal->buyer_profile_id,
            'supplier_profile_id' => $deal->supplier_profile_id,
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->optional()->paragraph(),
            'is_visible' => true,
            'hidden_by' => null,
            'hidden_reason' => null,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_visible' => false,
            'hidden_reason' => fake()->sentence(),
        ]);
    }
}
