<?php

declare(strict_types=1);

use App\Enums\LivingExpenseType;
use App\Nodifi\Lixi\Enum\LivingExpenseCategory;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Resource');

it('calculates monthly expense', function (string $frequency, LivingExpenseCategory $category, float $amount, LivingExpenseType $expectedLivingExpenseType, float $expectedValue) {
    $livingExpense = new LivingExpense([
        '@Amount' => $amount,
        '@Category' => $category,
        '@Frequency' => $frequency,
    ]);

    expect($livingExpense->toNodifi())->toBe([
        $expectedLivingExpenseType->value => $expectedValue,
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
        LivingExpenseType::PayTvAndStreamingServices,
        60.83,
    ];

    yield 'Fortnightly repayment personal care' => [
        'Fortnightly',
        LivingExpenseCategory::clothingAndPersonalCare(),
        100.00,
        LivingExpenseType::ClothingAndPersonalCare,
        216.67,
    ];

    yield 'Half Yearly pet care' => [
        'Half Yearly',
        LivingExpenseCategory::petCare(),
        250.00,
        LivingExpenseType::PetCare,
        41.67,
    ];

    yield 'Monthly health insurance' => [
        'Monthly',
        LivingExpenseCategory::healthInsurance(),
        425.00,
        LivingExpenseType::HealthInsurance,
        425.00,
    ];

    yield 'One Off private school tuition' => [
        'One Off',
        LivingExpenseCategory::privateSchoolingAndTuition(),
        1000.00,
        LivingExpenseType::PrivateSchooling,
        83.33,
    ];

    yield 'Quarterly rates' => [
        'Quarterly',
        LivingExpenseCategory::ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts(),
        400.00,
        LivingExpenseType::OwnerOccupiedCouncilRates,
        133.33,
    ];

    yield 'Weekly groceries' => [
        'Weekly',
        LivingExpenseCategory::groceries(),
        250.00,
        LivingExpenseType::GroceriesFoodAndAlcohol,
        1083.33,
    ];

    yield 'Yearly insurance' => [
        'Yearly',
        LivingExpenseCategory::insurance(),
        2100.00,
        LivingExpenseType::OtherInsurance,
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
