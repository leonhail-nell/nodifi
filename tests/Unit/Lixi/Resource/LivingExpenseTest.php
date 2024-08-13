<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Enum\LivingExpenseCategory;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Resource');

it('calculates monthly expense', function (string $frequency, LivingExpenseCategory $category, float $amount, string $expectedColumn, float $expectedValue) {
    $livingExpense = new LivingExpense([
        '@Amount' => $amount,
        '@Category' => $category,
        '@Frequency' => $frequency,
    ]);

    expect($livingExpense->toNodifi())->toBe([
        $expectedColumn => $expectedValue,
    ]);

    expect($livingExpense->toMonthly())->toBe($expectedValue);
})->with('livingExpenseProvider');

it('correctly maps mycrm lixi living expenses', function (string $description) {
    $livingExpense = new LivingExpense([
        '@Description' => $description,
        '@Amount' => 100.00,
        '@Frequency' => 'Monthly',
    ]);

    expect($livingExpense->category->equals(LivingExpenseCategory::from($description)))->toBeTrue();
    expect($livingExpense->toMonthly())->toBe(100.00);
})->with('myCrmLivingExpenseProvider');

dataset('livingExpenseProvider', function () {
    yield 'Daily internet' => [
        'Daily',
        LivingExpenseCategory::telephoneInternetPayTVAndMediaStreamingSubscriptions(),
        2.00,
        'living_tv_and_communications',
        60.83,
    ];

    yield 'Fortnightly repayment personal care' => [
        'Fortnightly',
        LivingExpenseCategory::clothingAndPersonalCare(),
        100.00,
        'living_food_and_clothing',
        216.67,
    ];

    yield 'Half Yearly pet care' => [
        'Half Yearly',
        LivingExpenseCategory::petCare(),
        250.00,
        'living_lifestyle',
        41.67,
    ];

    yield 'Monthly health insurance' => [
        'Monthly',
        LivingExpenseCategory::healthInsurance(),
        425.00,
        'living_insurance',
        425.00,
    ];

    yield 'One Off private school tuition' => [
        'One Off',
        LivingExpenseCategory::privateSchoolingAndTuition(),
        1000.00,
        'living_education',
        83.33,
    ];

    yield 'Quarterly rates' => [
        'Quarterly',
        LivingExpenseCategory::ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts(),
        400.00,
        'living_utilities_and_rates',
        133.33,
    ];

    yield 'Weekly groceries' => [
        'Weekly',
        LivingExpenseCategory::groceries(),
        250.00,
        'living_food_and_clothing',
        1083.33,
    ];

    yield 'Yearly insurance' => [
        'Yearly',
        LivingExpenseCategory::insurance(),
        2100.00,
        'living_insurance',
        175.00,
    ];
});

dataset('myCrmLivingExpenseProvider', function () {
    yield 'bodyCorporate' => ['bodyCorporate'];

    yield 'buildingInsurance' => ['buildingInsurance'];

    yield 'childCare' => ['childCare'];

    yield 'cinemaConcertsMemberships' => ['cinemaConcertsMemberships'];

    yield 'clothingFootwear' => ['clothingFootwear'];

    yield 'contentsInsurance' => ['contentsInsurance'];

    yield 'cosmetics' => ['cosmetics'];

    yield 'councilRates' => ['councilRates'];

    yield 'diningOut' => ['diningOut'];

    yield 'dryCleaning' => ['dryCleaning'];

    yield 'electricityGas' => ['electricityGas'];

    yield 'furnishingsElectrical' => ['furnishingsElectrical'];

    yield 'gambling' => ['gambling'];

    yield 'giftsMiscellaneous' => ['giftsMiscellaneous'];

    yield 'gymSports' => ['gymSports'];

    yield 'higherEducationVocationalTrainingexcludingHECSHELP' => ['higherEducationVocationalTrainingexcludingHECSHELP'];

    yield 'homeMobilePhone' => ['homeMobilePhone'];

    yield 'homeOperation' => ['homeOperation'];

    yield 'homeRepairs' => ['homeRepairs'];

    yield 'incomeProtection' => ['incomeProtection'];

    yield 'internetPayTVMediaStreamingSubscriptions' => ['internetPayTVMediaStreamingSubscriptions'];

    yield 'lifeInsurance' => ['lifeInsurance'];

    yield 'medicalHealth' => ['medicalHealth'];

    yield 'naturalTherapies' => ['naturalTherapies'];

    yield 'personalCare' => ['personalCare'];

    yield 'petrol' => ['petrol'];

    yield 'pets' => ['pets'];

    yield 'privateSchoolCosts' => ['privateSchoolCosts'];

    yield 'publicSchoolCosts' => ['publicSchoolCosts'];

    yield 'publicTransport' => ['publicTransport'];

    yield 'registration' => ['registration'];

    yield 'regularDonations' => ['regularDonations'];

    yield 'repairsMaintenance' => ['repairsMaintenance'];

    yield 'runningCosts' => ['runningCosts'];

    yield 'taxiRideSharing' => ['taxiRideSharing'];

    yield 'tollsParkingetc' => ['tollsParkingetc'];

    yield 'travelHolidays' => ['travelHolidays'];

    yield 'vehicleInsurance' => ['vehicleInsurance'];

    yield 'vehicleMaintenance' => ['vehicleMaintenance'];

    yield 'voluntarySuper' => ['voluntarySuper'];

    yield 'waterSewer' => ['waterSewer'];
});
