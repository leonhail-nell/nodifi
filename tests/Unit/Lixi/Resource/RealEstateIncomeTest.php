<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Illuminate\Support\Carbon;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies the monthly rental income amount', function () {
    Carbon::setTestNow('2022-06-28');

    $asset = new RealEstateAsset([
        'RentalIncome' => [
            [
                '@Frequency' => 'Weekly',
                '@RentalAmount' => 400.00,
            ],
            [
                '@Frequency' => 'Monthly',
                '@RentalAmount' => 1500.00,
            ],
        ],
    ]);

    expect($asset->income())->toBe([
        'person_id' => null,
        'incomeable_type' => 'assets',
        'incomeable_id' => null,
        'kind_id' => '12-21',
        'address_id' => null,
        'employment_job_status' => 'Other Income',
        'income_period' => 'Monthly',
        'income_situation' => 'Secondary',
        'investment_income' => 3233.00,
        'net_monthly_amount' => 3233.00,
        'start_date' => '2021-12-30',
    ]);
});

it('handles no rental income set', function () {
    Carbon::setTestNow('2022-06-28');

    expect((new RealEstateAsset())->income())->toBe([
        'person_id' => null,
        'incomeable_type' => 'assets',
        'incomeable_id' => null,
        'kind_id' => '12-21',
        'address_id' => null,
        'employment_job_status' => 'Other Income',
        'income_period' => 'Monthly',
        'income_situation' => 'Secondary',
        'investment_income' => 0.00,
        'net_monthly_amount' => 0.00,
        'start_date' => '2021-12-30',
    ]);
});

it('handles rental income', function () {
    Carbon::setTestNow('2022-06-27');

    expect((new RealEstateAsset($this->fixture('investment-income-asset')))->income())->toBe([
        'person_id' => 'Family_5163091',
        'incomeable_type' => 'assets',
        'incomeable_id' => 'FinancialInfo_7846714',
        'kind_id' => '12-21',
        'address_id' => 'Address_3421327',
        'employment_job_status' => 'Other Income',
        'income_period' => 'Monthly',
        'income_situation' => 'Secondary',
        'investment_income' => 3466.00,
        'net_monthly_amount' => 3466.00,
        'start_date' => '2021-12-29',
    ]);
});
