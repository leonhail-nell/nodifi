<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Addresses;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Income;
use App\Models\Application\Loan;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('correctly maps an address from business applicant', function () {
    $business = Business::factory()
        ->lmgaf()
        ->for($application = Application::factory()->has(Loan::factory()->commercialEntity()))
        ->has(Address::factory()->for($application)->business())
        ->create();

    expect(
        Arr::except(Addresses::fromBusiness($business)->toArray(), [
            'tradingAddress.addressId',
        ])
    )->toMatchSnapshot();
});
it('correctly maps an address from income', function () {
    $income = Income::factory([
        'abn' => '89105230019',
        'nature_of_business' => 'Financial aggregation services',
    ])->currentSelfEmployed()->for($application = Application::factory()->has(Loan::factory()->commercialSoleTrader()))
        ->for(Address::factory()->business()->for($application))
        ->create();

    expect(
        Arr::except(Addresses::fromIncome($income)->toArray(), [
            'tradingAddress.addressId',
        ])
    )->toMatchSnapshot();
});
