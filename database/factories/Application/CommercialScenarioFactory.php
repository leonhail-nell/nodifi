<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\CommercialScenario>
 */
class CommercialScenarioFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->text(),
            'description' => $this->faker->text(),
            'security_comments' => $this->faker->text(),
            'proposed_credit_conditions' => $this->faker->text(),
            'proposed_pricing' => $this->faker->text(),
            'recommendations' => $this->faker->text(),
        ];
    }

    public function primary()
    {
        return $this->state(fn () => [
            'is_primary' => true,
        ]);
    }

    public function withEntity()
    {
        return $this->afterCreating(function (CommercialScenario $commercialScenario) {
            $business = Business::factory()
                ->primaryCompanyBusiness()
                ->withAddress()
                ->for($commercialScenario->application)
                ->create();

            CommercialScenarioEntity::factory()
                ->for($commercialScenario)
                ->for($business)
                ->withSecuritiesAndFacilities()
                ->create();
        });
    }

    public function withPersonEntity()
    {
        return $this->afterCreating(function (CommercialScenario $commercialScenario) {
            $person = Person::factory()
                ->soleTrader()
                ->for($commercialScenario->application)
                ->create();

            CommercialScenarioEntity::factory()
                ->for($commercialScenario)
                ->for($person)
                ->create();
        });
    }
}
