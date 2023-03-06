<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ValidationRuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'id' => sprintf('%s-%s', Str::random(), random_int(1000, 9999)),
            'active' => 1,
            'resource' => $this->faker->randomElement(['applications', 'loans', 'addresses']),
            'strict' => $this->faker->randomElement([0, 1]),
            'level' => $this->faker->randomElement(['record', 'field']),
            'name' => $this->faker->name(),
            'value' => $this->faker->sentence(),
            'validator' => 'Laravel',
            'data' => ['rule' => 'nullable'],
        ];
    }

    public function loans()
    {
        return $this->state(fn () => [
            'resource' => 'loans',
        ]);
    }

    public function lenient()
    {
        return $this->state(fn () => [
            'strict' => '0',
        ]);
    }

    public function record()
    {
        return $this->state(fn () => [
            'level' => 'record',
        ]);
    }

    public function laravel()
    {
        return $this->state(fn () => [
            'validator' => 'Laravel',
        ]);
    }

    public function relatedRequired()
    {
        return $this->state(fn () => [
            'validator' => 'RelatedRequired',
        ]);
    }
}
