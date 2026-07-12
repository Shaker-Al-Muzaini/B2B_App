<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Deal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference_no' => 'CNT-'.fake()->unique()->numerify('######'),
            'deal_id' => Deal::factory(),
            'type' => 'execution_contract',
            'file_path' => 'contracts/'.fake()->uuid().'.pdf',
            'file_hash' => hash('sha256', fake()->uuid()),
            'status' => 'draft',
        ];
    }

    public function nda(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'nda']);
    }

    public function executionContract(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'execution_contract']);
    }

    public function awaitingBuyer(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'awaiting_buyer']);
    }

    public function awaitingSupplier(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'awaiting_supplier']);
    }

    public function fullySigned(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'fully_signed']);
    }

    public function voided(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'voided']);
    }
}
