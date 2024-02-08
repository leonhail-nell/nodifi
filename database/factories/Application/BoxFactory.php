<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Box;
use Illuminate\Database\Eloquent\Factories\Factory;

class BoxFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'folder' => $this->faker->randomNumber(4, true),
            // no folder relationship yet
            'b2c_folder' => $this->faker->randomNumber(4, true),
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Box $box) {
            foreach (array_keys($box->getAttributes()) as $attribute) {
                $box->setAttribute($attribute, null);
            }
        });
    }
}
