<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Commitment;
use App\Models\Application\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommitmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'application_id' => Application::factory(),
        ];
    }

    public function withTerms()
    {
        return $this->afterCreating(function (Commitment $commitment) {
            $commitment->terms()->save(
                Term::factory()->make()
            );
        });
    }
}
