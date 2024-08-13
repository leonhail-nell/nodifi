<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\BoardingOrWithParentContact;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use App\Models\Application\Reference;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps boarding and with parent contact', function (string $residentialSituation) {
    $occupancy = Occupancy::factory()
        ->current()
        ->for(Address::factory()->has(Reference::factory([
            'name' => 'Akira Tendo',
            'phone' => '0413688492',
        ])))
        ->create(['residential_situation' => $residentialSituation]);

    expect(BoardingOrWithParentContact::fromResidentialSituation($occupancy)->toArray())->toMatchSnapshot();
})->with('residentialSituationProvider');

it('returns null when address has no references', function () {
    $occupancy = Occupancy::factory()
        ->current()
        ->for(Address::factory())
        ->create(['residential_situation' => 'Boarder']);

    expect(BoardingOrWithParentContact::fromResidentialSituation($occupancy))->toBeNull();
});

it('returns null when occupancy is not boarding and with parent', function () {
    $occupancy = Occupancy::factory()
        ->current()
        ->rentingAgent()
        ->create();

    expect(BoardingOrWithParentContact::fromResidentialSituation($occupancy))->toBeNull();
});

it('returns null when occupancy is not current', function () {
    $occupancy = Occupancy::factory()
        ->previous()
        ->ownerOccupied()
        ->create(['residential_situation' => 'Boarder']);

    expect(BoardingOrWithParentContact::fromResidentialSituation($occupancy))->toBeNull();
});

dataset('residentialSituationProvider', function () {
    yield 'Boarder' => ['Boarder'];

    yield 'Living With Parents' => ['Living With Parents'];
});
