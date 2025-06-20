<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

describe(MotorVehicle::class, function () {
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
            'nvic' => null,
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

    it('determines if motor vehicle has an nvic', function (?string $idType, ?string $idValue, bool $hasNvic, array $mapping) {
        $vehicle = new MotorVehicle([
            '@AdditionalIDType' => $idType,
            '@AdditionalIDValue' => $idValue,
        ]);

        expect($vehicle)
            ->hasNvic()->toBe($hasNvic)
            ->toNodifi()->toMatchArray($mapping)
            ->toSecurity()->toMatchArray($mapping);
    })->with([
        'NVIC type, with value' => ['NVIC', '08XZ21', true, ['nvic' => '08XZ21']],
        'Other type, with value' => ['OTHER', '08XZ21', false, ['nvic' => null]],
        'NVIC type, no value' => ['NVIC', '', false, ['nvic' => null]],
        'No type, with value' => ['', '08XZ21', false, ['nvic' => null]],
        'No type, no value' => ['', '', false, ['nvic' => null]],
        'Null type, Null value' => [null, null, false, ['nvic' => null]],
    ]);
});
