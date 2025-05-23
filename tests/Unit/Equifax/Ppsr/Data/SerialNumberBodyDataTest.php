<?php

declare(strict_types=1);

use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Models\Application\EquifaxReport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps serial number body array correctly', function () {
    $equifaxReport = EquifaxReport::factory()
        ->for($user = $this->resolveActor('group_app_manager'))
        ->for($user->defaultGroup)
        ->create([
            'id' => 123,
            'form_request' => [
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'searchMethod' => SearchMethod::SerialNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
                'validateVIN' => false,
            ],
        ]);

    expect(SerialNumberBodyData::fromEquifaxReport($equifaxReport))
        ->toArray()
        ->toMatchSnapshot();
});
