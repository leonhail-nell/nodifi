<?php

namespace Database\Factories\Central;

use App\Models\Central\Lender;
use App\Models\Central\LenderContact;
use App\Models\Central\LenderFacet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

class LenderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->company(),
            'logo' => 'https://placehold.co/800x350',
            'categories' => ['prime' => $this->faker->boolean(), 'midprime' => $this->faker->boolean(), 'subprime' => $this->faker->boolean()],
            'applicant_types' => [],
            'loan_types' => [],
            'centrelink_only' => false,
            'active_from' => null,
            'active_to' => null,
        ];
    }

    public function prime()
    {
        return $this->state(fn () => [
            'categories' => ['prime' => true],
        ]);
    }

    public function midprime()
    {
        return $this->state(fn () => [
            'categories' => ['midprime' => true],
        ]);
    }

    public function subprime()
    {
        return $this->state(fn () => [
            'categories' => ['subprime' => true],
        ]);
    }

    public function consumer()
    {
        return $this->state(fn () => [
            'applicant_types' => ['Consumer'],
        ]);
    }

    public function commercial()
    {
        return $this->state(fn () => [
            'applicant_types' => ['Commercial'],
        ]);
    }

    public function secured()
    {
        return $this->state(fn () => [
            'loan_types' => ['Secured'],
        ]);
    }

    public function unsecured()
    {
        return $this->state(fn () => [
            'loan_types' => ['Unsecured'],
        ]);
    }

    public function centrelinkOnly()
    {
        return $this->state(fn () => [
            'centrelink_only' => 1,
        ]);
    }

    public function active()
    {
        return $this->state(fn () => [
            'active_from' => Date::now()->subSecond(),
            'active_to' => null,
        ]);
    }

    public function inactive()
    {
        return $this->state(fn () => [
            'active_from' => Date::now()->subWeek(),
            'active_to' => Date::now()->subDay(),
        ]);
    }

    public function withFacets()
    {
        return $this->afterCreating(function (Lender $lender) {
            $lender->facets()->save(LenderFacet::factory()->make([
                'lender_id' => $lender->id,
            ]));
        });
    }
    
    public function withContacts()
    {
        return $this->afterCreating(function (Lender $lender) {
            $lender->contacts()->save(LenderContact::factory()->make([
                'lender_id' => $lender->id,
            ]));
        });
    }
}
