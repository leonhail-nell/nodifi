<?php

namespace Database\Factories\Application;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'street_number' => $this->faker->randomDigit(),
            'street_name' => $this->faker->streetName(),
            'street_type' => $this->faker->streetSuffix(),
            'suburb' => $this->faker->randomElement(['Norwood', 'Edwardstown', 'Netley']),
            'state' => 'South Australia',
            'postcode' => '5000',
            'country' => (string) Country::australia(),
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
        return $this->afterMaking(function (Address $address) {
            foreach (array_keys($address->getAttributes()) as $attribute) {
                $address->setAttribute($attribute, null);
            }
        });
    }
}
