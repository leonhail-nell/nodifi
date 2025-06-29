<?php

declare(strict_types=1);

use App\ApplicationForms\Expenses\Actions\UpdateLivingExpenses;
use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\Enums\LivingExpenseType;
use App\Models\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('saves new living expenses', function () {
    $expense = Application\Expense::factory()->livingExpenses()->make();

    (new UpdateLivingExpenses())->__invoke(
        $expense,
        new LivingExpense(
            frequency: Frequency::monthly(),
            type: LivingExpenseType::OtherGeneralLiving,
            amount: Money::make(123.45)
        ),
        new LivingExpense(
            frequency: Frequency::weekly(),
            type: LivingExpenseType::PublicTransportAndParking,
            amount: Money::make(20.12)
        ),
    );

    expect($expense->livingExpenses)->toHaveCount(2);

    expect($expense->livingExpenses->first())
        ->type->toBe(LivingExpenseType::OtherGeneralLiving)
        ->frequency->value->toBe(Frequency::monthly()->value)
        ->amount->toFloat()->toBe(123.45);

    expect($expense->livingExpenses->last())
        ->type->toBe(LivingExpenseType::PublicTransportAndParking)
        ->frequency->value->toBe(Frequency::weekly()->value)
        ->amount->toFloat()->toBe(20.12);
});

it('saves existing living expenses', function () {
    $expense = Application\Expense::factory()
        ->livingExpenses()
        ->has(Application\LivingExpense::factory()->quarterlyElectricity())
        ->create();

    (new UpdateLivingExpenses())->__invoke(
        $expense,
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::Electricity,
            amount: Money::make(1293.89)
        ),
    );

    expect($expense->livingExpenses)->toHaveCount(1);

    expect($expense->livingExpenses->first())
        ->type->toBe(LivingExpenseType::Electricity)
        ->frequency->value->toBe(Frequency::annual()->value)
        ->amount->toFloat()->toBe(1293.89);
});

it('accurately updates the totals', function () {
    $expense = Application\Expense::factory()->livingExpenses()->make();

    (new UpdateLivingExpenses())->__invoke(
        $expense,
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::GroceriesFoodAndAlcohol,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::ClothingAndPersonalCare,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::VehicleRunningCosts,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::MotorVehicleRegistration,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::MotorVehicleMaintenance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::MotorVehicleFuel,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::OtherVehicleFuel,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::OtherVehicleMaintenance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::OtherVehicleRegistration,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::PublicTransportAndParking,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::Gas,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::Electricity,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::Water,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::OwnerOccupiedCouncilRates,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::InvestmentPropertyCouncilRates,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::BodyCorporateStrataLandTax,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::RecreationAndEntertainment,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::HolidaysAndTravel,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::Gambling,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::PetCare,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::PayTvAndStreamingServices,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::PhoneAndInternet,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::EarlyChildhoodEducation,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::FamilyMaintenance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::HomeAndContentsInsurance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::MotorVehicleInsurance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::OtherVehicleInsurance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::OtherInsurance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::HealthInsurance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::SicknessAccidentIncomeLifeInsurance,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::PublicSchooling,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::PrivateSchooling,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::HigherEducationAndCourses,
            amount: Money::make(120)
        ),
        new LivingExpense(
            frequency: Frequency::annual(),
            type: LivingExpenseType::OtherGeneralLiving,
            amount: Money::make(120)
        ),
    );

    expect($expense)
        ->payment_amount->toBe(340.00)
        ->payment_frequency->toBe(Frequency::monthly()->value)
        ->living_food_and_clothing->toBe(20.00)
        ->living_transport->toBe(80.00)
        ->living_utilities_and_rates->toBe(60.00)
        ->living_lifestyle->toBe(40.00)
        ->living_tv_and_communications->toBe(20.00)
        ->living_child_care_fees->toBe(10.00)
        ->living_family_maintenance->toBe(10.00)
        ->living_insurance->toBe(60.00)
        ->living_education->toBe(30.00)
        ->living_other_living_expenses->toBe(10.00);
});

it('fails if the expense record has an invalid kind', function () {
    (new UpdateLivingExpenses())->__invoke(Application\Expense::factory()->make());
})->throws(
    exception: RuntimeException::class,
    exceptionCode: UpdateLivingExpenses::ERROR_NOT_A_LIVING_EXPENSE
);

it('normalises the frequencies of living expenses when updating the total', function (
    Frequency $frequency1,
    Frequency $frequency2,
    float $total,
) {
    $expense = Application\Expense::factory()->livingExpenses()->make();

    (new UpdateLivingExpenses())->__invoke(
        $expense,
        new LivingExpense(
            frequency: $frequency1,
            type: LivingExpenseType::GroceriesFoodAndAlcohol,
            amount: Money::make(100)
        ),
        new LivingExpense(
            frequency: $frequency2,
            type: LivingExpenseType::ClothingAndPersonalCare,
            amount: Money::make(100)
        ),
    );

    expect($expense)
        ->payment_amount->toBe($total)
        ->payment_frequency->toBe(Frequency::monthly()->value)
        ->living_food_and_clothing->toBe($total);
})->with([
    'daily and weekly' => [
        fn () => Frequency::daily(),
        fn () => Frequency::weekly(),
        3_475.0,
    ],
    'weekly and fortnightly' => [
        fn () => Frequency::weekly(),
        fn () => Frequency::fortnightly(),
        650.0,
    ],
    'fortnightly and monthly' => [
        fn () => Frequency::fortnightly(),
        fn () => Frequency::monthly(),
        316.67,
    ],
    'monthly and quarterly' => [
        fn () => Frequency::monthly(),
        fn () => Frequency::quarterly(),
        133.33,
    ],
    'quarterly asn annual' => [
        fn () => Frequency::quarterly(),
        fn () => Frequency::annual(),
        41.66,
    ],
]);

it('does not update living expenses that are not attached to the expense', function () {
    $expense = Application\Expense::factory()
        ->livingExpenses()
        ->has(Application\LivingExpense::factory()->quarterlyElectricity())
        ->create();

    $otherExpense = Application\Expense::factory()
        ->livingExpenses()
        ->has(Application\LivingExpense::factory()->quarterlyElectricity())
        ->create();

    (new UpdateLivingExpenses())->__invoke(
        $expense,
        new LivingExpense(
            frequency: Frequency::monthly(),
            type: LivingExpenseType::Electricity,
            amount: Money::make(150)
        ),
    );

    expect($expense->livingExpenses)
        ->toHaveCount(1)
        ->first()->amount->toFloat()->toBe(150.0);

    expect($otherExpense->livingExpenses)
        ->toHaveCount(1)
        ->first()->amount->toFloat()->toBe(356.82);
});
