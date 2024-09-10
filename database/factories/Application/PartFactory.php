<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'priority' => $this->faker->numberBetween(0, 32767),
            // Column is smallint
            'kind_id' => $this->faker->randomElement(['10-1', '11-3', '1-4', '4-4', '5-2', '6-3', '9-9', '2-7']),
        ];
    }

    public function consumerIndividual()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::applicant(),
            'priority' => 1,
        ]);
    }

    public function individualPriority1()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::applicant(),
            'priority' => 1,
        ]);
    }

    public function individualPriority2()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::applicant(),
            'priority' => 2,
        ]);
    }

    public function nonBorrowingSpouse()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::nonBorrowingSpouse(),
        ]);
    }

    public function director()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::director(),
            'priority' => 0,
        ]);
    }

    public function trustee()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::trustee(),
            'priority' => 1,
        ]);
    }

    public function partner()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::partner(),
            'priority' => null,
        ]);
    }

    public function beneficialOwner()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::beneficialOwner(),
            'priority' => 0,
        ]);
    }

    public function guarantor()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::guarantor(),
            'priority' => 0,
        ]);
    }

    public function keyContact()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PartKind::keyContact(),
        ]);
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Part $part) {
            foreach (array_keys($part->getAttributes()) as $attribute) {
                $part->setAttribute($attribute, null);
            }
        });
    }
}
