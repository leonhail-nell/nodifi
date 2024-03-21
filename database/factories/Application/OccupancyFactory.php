<?php

namespace Database\Factories\Application;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

class OccupancyFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'start_date' => $this->faker->date(),
            'end_date' => $this->faker->date(),
            'residential_situation' => 'Mortgage - Owner Occupied',
            'occupancy_situation' => $this->faker->randomElement(['Current', 'Previous']),
            'estimated_term_in_months' => mt_rand(1, 12),
            'lender_pepper_is_mailing_residential' => 1,
        ];
    }

    public function ownerOccupied()
    {
        return $this->state(fn () => [
            'residential_situation' => 'Mortgage - Owner Occupied',
            'residential_category' => 'Owner Occupied',
            'lender' => [
                'financeOne' => [
                    'numberOfIndividualOnLease' => 1,
                ],
            ],
        ]);
    }

    public function rentingAgent()
    {
        return $this->state(fn () => [
            'residential_situation' => 'Renter - Agent',
            'residential_category' => 'Renting',
        ]);
    }

    public function rentingPrivate()
    {
        return $this->state(fn () => [
            'residential_situation' => 'Renter - Private',
            'residential_category' => 'Renting',
        ]);
    }

    public function current(?CarbonInterface $start = null)
    {
        return $this->state(fn () => [
            'start_date' => $start ?: Date::now()->subDays(30),
            'end_date' => null,
            'occupancy_situation' => 'Current',
            'residential_situation' => 'Mortgage - Owner Occupied',
        ]);
    }

    public function previous()
    {
        return $this->state(fn () => [
            'start_date' => Date::now()->subDays(30),
            'end_date' => Date::now()->subDay(),
            'occupancy_situation' => 'Previous',
        ]);
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function withAddress()
    {
        return $this->state(fn () => [
            'address_id' => Address::factory(),
        ]);
    }

    public function withPerson()
    {
        return $this->state(fn () => [
            'person_id' => Person::factory(),
        ]);
    }

    public function withInvestmentPropertyFinancials()
    {
        return $this
            ->state(fn () => [
                'address_id' => Address::factory()->create(),
                'person_id' => Person::factory()->create(),
            ])
            ->afterCreating(function (Occupancy $occupancy) {
                $occupancy->address->assets()->save(
                    tap(
                        Asset::factory()->investmentProperty()->create(),
                        fn ($asset) => $asset->people()->save($occupancy->person)
                    )
                );

                $occupancy->address->assets()->first()->expenses()->save(
                    $expense = tap(
                        Expense::factory()->mortgageInvestment()->create(),
                        fn ($expense) => $expense->people()->save($occupancy->person)
                    )
                );
                $occupancy->address->expenses()->save($expense);

                $occupancy->address->assets()->first()->liabilities()->save(
                    tap(
                        Liability::factory()->mortgageInvestment()->create(),
                        fn ($liability) => $liability->people()->save($occupancy->person)
                    )
                );
            });
    }

    public function withRentingFinancials()
    {
        return $this
            ->state(fn () => [
                'address_id' => Address::factory()->create(),
                'person_id' => Person::factory()->create(),
            ])
            ->afterCreating(function (Occupancy $occupancy) {
                $occupancy->address->expenses()->save(
                    tap(
                        Expense::factory()->mortgageInvestment()->create(),
                        fn ($expense) => $expense->people()->save($occupancy->person)
                    )
                );
            });
    }

    public function null()
    {
        return $this->afterMaking(function (Occupancy $occupancy) {
            foreach (array_keys($occupancy->getAttributes()) as $attribute) {
                $occupancy->setAttribute($attribute, null);
            }
        });
    }
}
