<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SubFactory extends Factory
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

    public function submitted()
    {
        return $this->state(fn () => [
            'sf_lead' => Str::random(18),
            'status' => 'Submitted',
        ]);
    }

    public function settled()
    {
        return $this->state(fn () => [
            'sf_lead' => Str::random(18),
            'sf_opportunity' => Str::random(18),
            'status' => 'Closed',
            'stage' => 'Won',
        ]);
    }

    public function lost()
    {
        return $this->state(fn () => [
            'sf_lead' => Str::random(18),
            'sf_opportunity' => Str::random(18),
            'status' => 'Closed',
            'stage' => 'Lost',
        ]);
    }

    public function scenario()
    {
        return $this->state(fn () => [
            'sf_scenario' => 'Some Scenario',
        ]);
    }
}
