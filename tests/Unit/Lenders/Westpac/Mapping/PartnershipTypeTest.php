<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\PartnershipType;
use App\Models\Application\Business;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps partnership type', function () {
    expect($this->xmlWithoutUniqueIdentifiers(
        PartnershipType::fromBusiness(Business::factory()->make([
            'business_legal_name' => 'A Test Business',
            'abn_number' => '89105230019',
            'acn_number' => '105230019',
            'date_registered_abn' => '2023-01-01',
            'gst_registered' => 'No',
        ]))->toArray()
    ))->toMatchSnapshot();
});

it('correctly serialises partnership type', function () {
    $dto = PartnershipType::fromBusiness(Business::factory()->make([
        'business_legal_name' => 'A Test Business',
        'abn_number' => '89105230019',
        'acn_number' => '105230019',
        'date_registered_abn' => '2023-01-01',
    ]))->toArray();

    expect($dto['PartnershipName'])->toBe('A Test Business');
    expect($dto['CompanyNumber']['ABN'])->toBe('89105230019');
    expect($dto['CompanyNumber']['ACN'])->toBe('105230019');
    expect($dto['CompanyNumber']['DateABNRegistered'])->toBe('1/1/2023');
});
