<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\MotorVehicleType;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps motor vehicle', function () {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

    $dto = MotorVehicleType::fromPurchase($application->purchases->first());

    expect(
        $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
    )->toMatchSnapshot();
});
