<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'account_type' => fake()->randomElement(['supplier', 'buyer', 'admin']),
            'phone' => fake()->unique()->numerify('05########'),
            'phone_verified' => fake()->boolean(70),
            'status' => fake()->randomElement(['pending', 'active', 'suspended']),
            'last_login_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function supplier(): static
    {
        return $this->state(fn (array $attributes) => ['account_type' => 'supplier']);
    }

    public function buyer(): static
    {
        return $this->state(fn (array $attributes) => ['account_type' => 'buyer']);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => ['account_type' => 'admin']);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'active']);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'suspended']);
    }
}
