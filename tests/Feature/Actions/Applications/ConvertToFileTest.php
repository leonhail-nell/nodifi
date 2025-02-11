<?php

declare(strict_types=1);

use App\Actions\Applications\ConvertToFile;
use App\Enums\LenderSlug;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('returns a valid file path', function () {
    Storage::fake();

    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

    $path = ConvertToFile::make()->__invoke($application);

    Storage::assertExists($path);
});

it('returns the file url', function () {
    Storage::fake();

    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

    $path = ConvertToFile::make()->__invoke($application);

    $uri = ConvertToFile::make()->__invoke(
        application: $application,
        returnUrl: true,
    );

    expect($uri)->toEqual(asset($path));
});
