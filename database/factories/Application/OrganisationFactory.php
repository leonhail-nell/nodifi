<?php

namespace Database\Factories\Application;

use App\Models\Application\Organisation;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrganisationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'id' => time(),
            'name' => $this->faker->name(),
        ];
    }

    public function null()
    {
        return $this->afterMaking(function (Organisation $organisation) {
            foreach (array_keys($organisation->getAttributes()) as $attribute) {
                $organisation->setAttribute($attribute, null);
            }
        });
    }
}
