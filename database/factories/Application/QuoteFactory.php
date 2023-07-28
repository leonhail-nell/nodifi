<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;
use Tests\Concerns\HasPayloads;

class QuoteFactory extends Factory
{
    use HasPayloads;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'quoteable_type' => 'quote-settings',
            'quoteable_id' => 1,
        ];
    }

    public function withResult()
    {
        return $this->state(fn () => [
            'results' => $this->fixture('run-quote-service-results-object', false),
        ]);
    }
}
