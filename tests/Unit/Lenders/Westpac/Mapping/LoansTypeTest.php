<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\LoansType;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps financed goods', function () {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

    $dto = LoansType::fromApplication($application);

    expect($dto->loan)->toHaveCount(1);
    expect($dto->loan[0]->UniqueID)->toBe(ModelStore::get($application->loan));

    expect(
        $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
    )->toMatchSnapshot();
});
