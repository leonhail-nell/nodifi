<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\MortgageContact;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps mortgage contact', function () {
    $occupancy = Occupancy::factory()
        ->current()
        ->ownerOccupied()
        ->for(Person::factory()->has(Liability::factory()->mortgageOwner()))
        ->create();

    expect(MortgageContact::fromResidentialSituation($occupancy)->toArray())->toMatchSnapshot();
});

it('returns null when occupancy is not mortgage occupied', function () {
    $occupancy = Occupancy::factory()
        ->current()
        ->rentingAgent()
        ->create();

    expect(MortgageContact::fromResidentialSituation($occupancy))->toBeNull();
});

it('returns null when occupancy is not current', function () {
    $occupancy = Occupancy::factory()
        ->previous()
        ->ownerOccupied()
        ->create();

    expect(MortgageContact::fromResidentialSituation($occupancy))->toBeNull();
});
