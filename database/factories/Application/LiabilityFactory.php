<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use Illuminate\Database\Eloquent\Factories\Factory;

class LiabilityFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'amount_financed' => $this->faker->randomFloat(),
            'amount_owing' => $this->faker->randomFloat(),
            'credit_limit' => $this->faker->randomFloat(),
            'description_other' => $this->faker->sentence(),
            'end_date' => $this->faker->date(),
            'financial_institution' => $this->faker->randomElement(config('values.financial_institutions')),
            'interest_rate' => $this->faker->randomFloat(),
            'liability_description' => $this->faker->sentence(),
            'loan_account_number' => $this->faker->ean8(),
            'mortgage_structure' => $this->faker->randomElement(config('values.mortgage_structures')),
            'other_institution' => $this->faker->name(),
            'to_be_paid_out' => $this->faker->randomElement(config('values.boolean')),
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function mortgageOwner()
    {
        return $this->state(fn () => [
            'kind_id' => (string) LiabilityKind::mortgageOwnerOccupied(),
            'amount_owing' => 99000,
            'to_be_paid_out' => 'No',
            'credit_limit' => 12345,
            'amount_financed' => 54321,
            'liability_description' => 'This is a test description.',
            'financial_institution' => 'Resimac',
        ]);
    }

    public function mortgageInvestment()
    {
        return $this->state(fn () => [
            'kind_id' => (string) LiabilityKind::mortgageInvestment(),
            'amount_owing' => 99000,
            'to_be_paid_out' => 'No',
            'credit_limit' => 12345,
            'amount_financed' => 54321,
            'liability_description' => 'This is a test description.',
            'financial_institution' => 'Resimac',
        ]);
    }

    public function creditCard()
    {
        return $this->state(fn () => [
            'kind_id' => (string) LiabilityKind::creditCard(),
            'amount_owing' => 10000,
            'to_be_paid_out' => 'No',
            'credit_limit' => 12345,
            'amount_financed' => 54321,
            'liability_description' => 'This is a test description.',
            'financial_institution' => 'Resimac',
        ]);
    }

    public function carLoan()
    {
        return $this->state(fn () => [
            'kind_id' => (string) LiabilityKind::carLoan(),
            'amount_owing' => 10000,
            'to_be_paid_out' => 'No',
            'credit_limit' => null,
            'amount_financed' => 54321,
            'liability_description' => null,
            'financial_institution' => 'ANZ',
        ]);
    }

    public function unsecuredPersonalLoan()
    {
        return $this->state(fn () => [
            'kind_id' => (string) LiabilityKind::unsecuredPersonalLoan(),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Liability $liability) {
            foreach (array_keys($liability->getAttributes()) as $attribute) {
                $liability->setAttribute($attribute, null);
            }
        });
    }

    public function buyNowPayLater()
    {
        return $this->state(fn () => [
            'kind_id' => (string) LiabilityKind::buyNowPayLater(),
        ]);
    }
}
