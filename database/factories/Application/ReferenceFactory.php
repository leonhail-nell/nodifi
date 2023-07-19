<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds\Reference as ReferenceKind;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReferenceFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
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

    public function accountant()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ReferenceKind::accountant(),
            'name' => 'Accountant',
            'email' => 'accountant@pgatest.com',
            'phone' => '0484371494',
            'business_name' => 'Brayan Gorczany',
        ]);
    }

    public function landlord()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ReferenceKind::landlord(),
            'name' => 'Landlord',
            'email' => 'landlord@pgatest.com',
            'phone' => '0484371494',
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
