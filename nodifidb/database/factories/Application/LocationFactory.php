<?php

namespace Database\Factories\Application;

use App\Models\Application\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

class LocationFactory extends Factory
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
            'postcode' => $this->faker->numberBetween(1000, 9999),
            'locality' => $this->faker->locale(),
            /** @psalm-suppress UndefinedMagicMethod */
            'state_abr' => $this->faker->stateAbbr(),
            'country' => $this->faker->country(),
        ];
    }

    public function withApplication()
    {
        return $this->state([]);
    }

    public function null()
    {
        return $this->afterMaking(function (Location $location) {
            foreach (array_keys($location->getAttributes()) as $attribute) {
                $location->setAttribute($attribute, null);
            }
        });
    }
}
