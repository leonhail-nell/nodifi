<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;
use Illuminate\Support\Arr;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps a financial asset', function () {
    $asset = new FinancialAsset($this->fixture('financial-asset'));

    expect($asset->toNodifi())->toBe([
        'financial_institution' => 'Other',
        'other_institution' => 'Commonwealth Bank of Australia',
        'bank_account_name' => 'Savings',
        'bank_account_number' => '987654321',
        'bsb_number' => '123456',
    ]);
});

it('correctly maps a financial asset with known institution', function () {
    $fixture = with($this->fixture('financial-asset'), function ($fixture) {
        Arr::set($fixture, 'AccountNumber.@FinancialInstitution', 'Westpac Bank');
        Arr::set($fixture, 'AccountNumber.@OtherFIName', '');

        return $fixture;
    });

    $asset = new FinancialAsset($fixture);

    expect($asset->toNodifi())->toBe([
        'financial_institution' => 'Westpac Bank',
        'other_institution' => null,
        'bank_account_name' => 'Savings',
        'bank_account_number' => '987654321',
        'bsb_number' => '123456',
    ]);
});
