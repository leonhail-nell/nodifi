<?php

namespace Database\Factories\Application;

use App\Models\Application\Theme;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'slug' => $this->faker->slug(),
            'active_theme_id' => $this->faker->numberBetween(1, 100),
        ];
    }

    public function canOwnApplications()
    {
        return $this->state(fn () => [
            'can_own_applications' => 1,
            'name' => 'Nodifi',
        ]);
    }

    public function cannotOwnApplications()
    {
        return $this->state(fn () => [
            'can_own_applications' => 0,
        ]);
    }

    public function withEmailTheme()
    {
        return $this->state(fn () => [
            'active_email_theme_id' => Theme::factory()->create([
                'id' => $this->faker->numerify('#######'),
            ]),
        ]);
    }
}
