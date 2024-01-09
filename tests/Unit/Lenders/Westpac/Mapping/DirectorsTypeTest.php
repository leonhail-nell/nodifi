<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\DirectorsType;
use App\Models\Application\Business;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps directors', function () {
    $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

    $dto = DirectorsType::fromBusiness(
        $business = Business::first(),
    );

    expect($dto->director)->toHaveCount(1);
    expect($dto->director[0]->references->reference[0])->toBe(ModelStore::get($business->directors->first()->child));
});
