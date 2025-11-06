<?php

namespace Database\Factories\Application;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'street_number' => $this->faker->randomDigit(),
            'street_name' => $this->faker->streetName(),
            'street_type' => 'Road',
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

    /**
     * @link https://www.nzpost.co.nz/sites/nz/files/2021-10/adv356-address-and-layout-guide-aug-2021.pdf
     */
    public function newZealand()
    {
        return $this->state(fn () => [
            'street_number' => '137',
            'street_name' => 'Becroft',
            'street_type' => 'Drive',
            'suburb' => 'Forrest Hill',
            'state' => 'Auckland',
            'postcode' => '0620',
            'country' => (string) Country::newZealand(),
        ]);
    }

    public function business()
    {
        return $this->state(fn () => [
            'street_number' => 262,
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
            'country' => (string) Country::australia(),
        ]);
    }

    public function fakeStreet()
    {
        return $this->state(fn () => [
            'street_number' => 123,
            'street_name' => 'Fake',
            'street_type' => 'Street',
            'suburb' => 'Adelaide',
            'state' => (string) State::southAustralia(),
            'postcode' => '5000',
            'country' => (string) Country::australia(),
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
