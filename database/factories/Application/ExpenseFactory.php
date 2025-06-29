<?php

namespace Database\Factories\Application;

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'financial_institution' => $this->faker->randomElement(config('values.financial_institutions')),
            'other_institution' => $this->faker->sentence(nbWords: 8, variableNbWords: true),
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function livingExpenses()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::livingExpenses(),
            'payment_frequency' => (string) Frequency::monthly(),
            'payment_amount' => 1000,
            'living_food_and_clothing' => 100,
            'living_transport' => 100,
            'living_utilities_and_rates' => 100,
            'living_lifestyle' => 100,
            'living_tv_and_communications' => 100,
            'living_child_care_fees' => 100,
            'living_family_maintenance' => 100,
            'living_insurance' => 100,
            'living_education' => 100,
            'living_other_living_expenses' => 100,
            'lender_pepper_living_description' => 'Test description',
            'lender_wisr_living_car_home_insurance' => 0,
            'lender_wisr_living_car_motorbike_registration' => 0,
            'lender_wisr_living_clothing' => 0,
            'lender_wisr_living_council_rates' => 0,
            'lender_wisr_living_entertainment' => 0,
            'lender_wisr_living_basic' => 0,
            'lender_wisr_living_household' => 0,
            'lender_wisr_living_health_insurance' => 0,
            'lender_wisr_living_petrol_maintenance' => 0,
            'lender_wisr_living_phone_internet' => 0,
            'lender_wisr_living_second_car_motorbike' => 0,
            'lender_wisr_living_transportation_other' => 0,
            'lender_wisr_living_utilities' => 0,
        ]);
    }

    public function mortgageInvestment()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::mortgageInvestment(),
            'payment_frequency' => (string) Frequency::weekly(),
            'payment_amount' => 2000,
        ]);
    }

    public function mortgageOwner()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::mortgageOwnerOccupied(),
            'payment_frequency' => (string) Frequency::weekly(),
            'payment_amount' => 2000,
        ]);
    }

    public function boarder()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::boarder(),
            'payment_frequency' => (string) Frequency::monthly(),
            'payment_amount' => 900,
        ]);
    }

    public function renterAgent()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::renterAgent(),
            'payment_frequency' => (string) Frequency::fortnightly(),
            'payment_amount' => 800,
        ]);
    }

    public function renterPrivate()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::renterPrivate(),
            'payment_frequency' => (string) Frequency::fortnightly(),
            'payment_amount' => 450,
        ]);
    }

    public function livingWithParents()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::livingWithParents(),
            'payment_frequency' => (string) Frequency::fortnightly(),
            'payment_amount' => 250,
        ]);
    }

    public function creditCard()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::creditCard(),
            'payment_frequency' => (string) Frequency::fortnightly(),
            'payment_amount' => 2000,
        ]);
    }

    public function lineOfCreditSecured()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::lineOfCreditSecured(),
            'payment_frequency' => (string) Frequency::monthly(),
            'payment_amount' => 2000,
        ]);
    }

    public function fuelCard()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::fuelCard(),
            'payment_frequency' => (string) Frequency::monthly(),
            'payment_amount' => 5860,
        ]);
    }

    public function fuelCardDailyFrequency()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::fuelCard(),
            'payment_frequency' => (string) Frequency::daily(),
            'payment_amount' => 1234,
        ]);
    }

    public function carLoan()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::carLoan(),
            'payment_frequency' => (string) Frequency::monthly(),
            'payment_amount' => 3000,
        ]);
    }

    public function employerProvided()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::employerProvided(),
            'payment_frequency' => (string) Frequency::weekly(),
            'payment_amount' => 1234,
        ]);
    }

    public function otherAssetLoan()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::otherAssetLoan(),
            'payment_frequency' => (string) Frequency::monthly(),
            'payment_amount' => 567,
        ]);
    }

    public function unsecuredPersonalLoan()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::unsecuredPersonalLoan(),
            'payment_frequency' => (string) Frequency::fortnightly(),
            'payment_amount' => 900,
        ]);
    }

    public function otherExpense()
    {
        return $this->state(fn () => [
            'kind_id' => (string) ExpenseKind::otherExpense(),
            'payment_frequency' => (string) Frequency::weekly(),
            'payment_amount' => 30,
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Expense $expense) {
            foreach (array_keys($expense->getAttributes()) as $attribute) {
                $expense->setAttribute($attribute, null);
            }
        });
    }

    public function withLivingExpenses()
    {
        return $this->afterCreating(function (Expense $expense) {
            $expense->livingExpenses()->saveMany([
                LivingExpense::factory()->electricity()->make(),
                LivingExpense::factory()->gambling()->make(),
                LivingExpense::factory()->recreationAndEntertainment()->make(),
            ]);
        });
    }

    public function isToBePaidOut()
    {
        return $this->state(fn () => [
            'to_be_paid_out' => YesNo::Yes,
        ]);
    }
}
