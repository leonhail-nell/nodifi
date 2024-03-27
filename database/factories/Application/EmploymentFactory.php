<?php

namespace Database\Factories\Application;

use App\Models\Application\Employment;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\Employment>
 */
class EmploymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        ];
    }

    public function paygEmployment()
    {
        return $this->state([
            'kind_id' => Kinds\Income::PAYGEmployment()->value,
        ]);
    }

    public function selfEmployed()
    {
        return $this->state([
            'kind_id' => Kinds\Income::selfEmployed()->value,
        ]);
    }

    public function current()
    {
        return $this->state([
            'income_situation' => Values\IncomeSituation::current()->value,
            'end_date' => null,
        ]);
    }

    public function previous()
    {
        return $this->state([
            'income_situation' => Values\IncomeSituation::previous()->value,
            'start_date' => Date::today()->subYears(3)->subDay(),
            'end_date' => Date::today()->subDay(),
        ]);
    }

    public function withPerson(array $attributes = [])
    {
        return $this->afterCreating(function (Employment $employment) use ($attributes) {
            $employment->people()->create($attributes);
        });
    }
}
