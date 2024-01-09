<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\PartnershipsType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps partnerships type', function () {
    expect($this->xmlWithoutUniqueIdentifiers(
        PartnershipsType::fromApplication(
            Application::factory()->has(
                Business::factory([
                    'kind_id' => Kinds\Business::partnership(),
                    'business_legal_name' => 'A Test Business',
                    'abn_number' => '89105230019',
                    'acn_number' => '105230019',
                    'date_registered_abn' => '2023-01-01',
                    'gst_registered' => 'No',
                ])
            )->create()
        )->toArray()
    ))->toMatchSnapshot();
});

it('correctly serialises partnerships type', function () {
    $dto = PartnershipsType::fromApplication(
        Application::factory()
            ->has(
                Business::factory([
                    'kind_id' => Kinds\Business::partnership(),
                    'business_legal_name' => 'A Test Partnership',
                    'abn_number' => '89105230019',
                    'acn_number' => '105230019',
                    'date_registered_abn' => '2023-01-01',
                    'gst_registered' => 'No',
                ])
            )
            ->has(
                Business::factory([
                    'kind_id' => Kinds\Business::company(),
                    'business_legal_name' => 'A Test Company',
                    'abn_number' => '70671015857',
                    'acn_number' => '671015857',
                    'date_registered_abn' => '2022-01-01',
                    'gst_registered' => 'No',
                ])
            )
            ->create()
    )->toArray();

    expect($dto['Partnership'])->toHaveCount(1);

    expect($dto['Partnership'][0]['PartnershipName'])->toBe('A Test Partnership');
    expect($dto['Partnership'][0]['CompanyNumber']['ABN'])->toBe('89105230019');
    expect($dto['Partnership'][0]['CompanyNumber']['ACN'])->toBe('105230019');
    expect($dto['Partnership'][0]['CompanyNumber']['DateABNRegistered'])->toBe('1/1/2023');
    expect($dto['Partnership'][0]['OrgRegisteredForGST'])->toBe('No');
});
