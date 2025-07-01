<?php

declare(strict_types=1);

use App\Enums\LivingExpenseType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps expense details', function () {
    $expenseDetails = new ExpenseDetails($this->fixture('expense-details'));

    Assert::assertArraySubset([
        'living_expenses' => [
            'Family_5163095' => [
                'kind_id' => '11-16',
                LivingExpenseType::OtherGeneralLiving->value => 2_047.00,
                LivingExpenseType::PublicSchooling->value => 20.00,
                LivingExpenseType::PrivateSchooling->value => 15.00,
                LivingExpenseType::HigherEducationAndCourses->value => 30.00,
                LivingExpenseType::GroceriesFoodAndAlcohol->value => 45.00,
                LivingExpenseType::Electricity->value => 143.00,
                LivingExpenseType::OwnerOccupiedCouncilRates->value => 644.00,
                LivingExpenseType::Water->value => 333.00,
                LivingExpenseType::BodyCorporateStrataLandTax->value => 243.00,
                LivingExpenseType::OwnerOccupiedPropertyMaintenance->value => 66.00,
                LivingExpenseType::HomeAndContentsInsurance->value => 140.00,
                LivingExpenseType::HealthInsurance->value => 22.00,
                LivingExpenseType::MedicalAndHealth->value => 77.00,
                LivingExpenseType::ClothingAndPersonalCare->value => 350.00,
                LivingExpenseType::PetCare->value => 100.00,
                LivingExpenseType::RecreationAndEntertainment->value => 215.00,
                LivingExpenseType::HolidaysAndTravel->value => 90.00,
                LivingExpenseType::Gambling->value => 9.00,
                LivingExpenseType::PhoneAndInternet->value => 30.00,
                LivingExpenseType::PayTvAndStreamingServices->value => 20.00,
                LivingExpenseType::MotorVehicleFuel->value => 100.00,
                LivingExpenseType::MotorVehicleRegistration->value => 433.33,
                LivingExpenseType::MotorVehicleMaintenance->value => 8.33,
                LivingExpenseType::PublicTransportAndParking->value => 166.66,
                'payment_amount' => 5468.32,
                'payment_frequency' => 'Monthly',
            ],
        ],
        'other_commitments' => [
            'Family_5163095' => [
                'kind_id' => '11-16',
                'payment_amount' => 50.00,
                'payment_frequency' => 'Monthly',
                LivingExpenseType::FamilyMaintenance->value => 50.00,
            ],
        ],
    ], $expenseDetails->toNodifi());
});

it('correctly handles no expenses', function () {
    $expenseDetails = new ExpenseDetails();

    expect($expenseDetails->toNodifi())->toBe([
        'living_expenses' => [],
        'other_commitments' => [],
        'accommodation_expenses' => [],
    ]);
});

it('correctly aggregates owned and unowned living expenses', function () {
    $expenseDetails = new ExpenseDetails([
        '@LivingExpense' => [
            [
                '@Category' => 'Groceries',
                '@Description' => 'Weekly groceries',
                '@Frequency' => 'Weekly',
                '@Amount' => 350.0,
            ],
            [
                '@Category' => 'Telephone, internet, pay TV and media streaming subscriptions',
                '@Description' => 'Internet',
                '@Frequency' => 'Monthly',
                '@Amount' => 109.0,
            ],
            [
                '@Category' => 'Childcare',
                '@Description' => 'Childcare',
                '@Frequency' => 'Weekly',
                '@Amount' => 250.0,
                '@PercentResponsible' => [
                    '@Owner' => [
                        [
                            '@Percent' => 100,
                            '@x_Party' => '10293837',
                        ],
                    ],
                ],
            ],
        ],
    ]);

    expect($expenseDetails->toNodifi()['living_expenses'])->toMatchArray([
        'Application' => [
            LivingExpenseType::GroceriesFoodAndAlcohol->value => 1_516.67,
            LivingExpenseType::PayTvAndStreamingServices->value => 109.0,
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 1_625.67,
        ],
        '10293837' => [
            LivingExpenseType::OtherGeneralLiving->value => 1_083.33,
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 1_083.33,
        ],
    ]);
});
