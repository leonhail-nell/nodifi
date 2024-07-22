<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Enums\LivingExpenseType;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Database\Eloquent\Factories\Factory;

class LivingExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => $this->faker->unique()->randomElement(LivingExpenseType::cases()),
            'amount' => $this->faker->randomFloat(2, 0, 10000),
            'frequency' => Frequency::from(
                $this->faker->randomElement(Frequency::toValues())
            ),
        ];
    }

    public function withExpense($attributes = [])
    {
        return $this->state([
            'expense_id' => Expense::factory()->create($attributes)->id,
        ]);
    }

    public function electricityBill()
    {
        return $this->state([
            'type' => LivingExpenseType::Electricity,
            'amount' => 356.82,
            'frequency' => Frequency::quarterly(),
        ]);
    }
}
