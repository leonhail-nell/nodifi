<?php

namespace Database\Factories\Application;

use App\Models\Application\GroupOrganisation;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupOrganisationFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'id' => time(),
            'name' => $this->faker->name(),
        ];
    }

    public function null()
    {
        return $this->afterMaking(function (GroupOrganisation $organisation) {
            foreach (array_keys($organisation->getAttributes()) as $attribute) {
                $organisation->setAttribute($attribute, null);
            }
        });
    }
}
