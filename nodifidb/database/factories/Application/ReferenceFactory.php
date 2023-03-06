<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Reference;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReferenceFactory extends Factory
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
            'business_name' => $this->faker->name(),
            'email' => $this->faker->email(),
            'is_business' => $this->faker->randomElement(config('values.boolean')),
            'phone' => $this->faker->phoneNumber(),
            'date' => $this->faker->date(),
            'relationship' => $this->faker->randomElement(config('values.relationships')),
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
        return $this->afterMaking(function (Reference $reference) {
            foreach (array_keys($reference->getAttributes()) as $attribute) {
                $reference->setAttribute($attribute, null);
            }
        });
    }
}
