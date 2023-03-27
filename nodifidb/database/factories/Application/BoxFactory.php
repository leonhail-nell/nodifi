<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Box;
use Illuminate\Database\Eloquent\Factories\Factory;

class BoxFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'folder' => $this->faker->randomNumber(),
            // no folder relationship yet
            'b2c_folder' => $this->faker->randomNumber(),
        ];
    }

    public function withApplication($params = [])
    {
        return $this->state(fn () => [
            'application_id' => Application::factory($params),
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
