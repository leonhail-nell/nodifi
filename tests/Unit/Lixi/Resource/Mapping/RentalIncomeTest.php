<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome;
use Illuminate\Support\Carbon;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps rental income', function () {
    $income = new RentalIncome($this->fixture('rental-income'));

    Assert::assertArraySubset([
        'end_date' => null,
        'income_period' => 'Monthly',
        'income_situation' => 'Secondary',
        'investment_income' => 1300.00,
        'start_date' => '2021-11-22',
    ], $income->toNodifi());
});

it('maps start date if not set', function () {
    Carbon::setTestNow('2022-06-28');

    $income = new RentalIncome([
        '@StartDate' => null,
    ]);

    Assert::assertArraySubset([
        'start_date' => '2021-12-30',
    ], $income->toNodifi());
});
