<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies motor vehicle details', function () {
    $vehicle = new MotorVehicle([
        '@Make' => 'Tesla',
        '@Model' => 'Model 3',
        '@Variant' => 'Long Range',
        '@Year' => '2022',
    ]);

    expect($vehicle->toNodifi())->toBe([
        'make' => 'Tesla',
        'model' => 'Model 3 Long Range',
        'year_of_manufacture' => '2022',
    ]);
});

it('identifies a motor bike', function () {
    $vehicle = new MotorVehicle([
        '@Description' => '2022 Harley',
        '@Type' => 'Motorcycle',
    ]);

    expect($vehicle->isMotorcycle())->toBeTrue();
});

it('identifies a motor bike by description', function () {
    $vehicle = new MotorVehicle([
        '@Description' => '2022 Harley (Bike)',
        '@Type' => 'Car',
    ]);

    expect($vehicle->isMotorcycle())->toBeTrue();
});
