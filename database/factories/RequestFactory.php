<?php

namespace Database\Factories;

use App\Models\BuyerProfile;
use App\Models\Category;
use App\Models\Request;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Request>
 */
class RequestFactory extends Factory
{
    protected $model = Request::class;

    public function definition(): array
    {
        $budgetMin = fake()->randomFloat(2, 500, 5000);

        return [
            'reference_no' => 'REQ-'.fake()->unique()->numerify('######'),
            'buyer_profile_id' => BuyerProfile::factory(),
            'category_id' => Category::factory(),
            'title' => fake()->sentence(6),
            'description' => fake()->paragraph(),
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMin + fake()->randomFloat(2, 500, 10000),
            'required_by' => fake()->optional()->dateTimeBetween('+1 week', '+3 months'),
            'offers_deadline' => fake()->optional()->dateTimeBetween('+3 days', '+1 month'),
            'status' => 'draft',
            'offers_count' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'offers_deadline' => fake()->dateTimeBetween('+3 days', '+1 month'),
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'closed']);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'cancelled']);
    }
}
