<?php

declare(strict_types=1);

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Enum\VehicleSubtype;
use App\Nodifi\Lixi\Enum\VehicleType;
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

    it('correctly identifies trailers', function (VehicleSubtype $subType) {
        $vehicle = new MotorVehicle([
            '@Type' => VehicleType::trailer()->value,
            '@SubType' => $subType?->value,
        ]);

        expect($vehicle->purchaseKind())->toEqual(Purchase::lightTrailer());
    })->with([
        'Cable trailer' => [
            fn () => VehicleSubtype::cableTrailer(),
        ],
        'Dog trailer' => [
            fn () => VehicleSubtype::dogTrailer(),
        ],
        'Flat top trailer' => [
            fn () => VehicleSubtype::flatTopTrailer(),
        ],
        'Low loader trailer' => [
            fn () => VehicleSubtype::lowLoaderTrailer(),
        ],
        'Plant trailer' => [
            fn () => VehicleSubtype::plantTrailer(),
        ],
        'Refrigerated trailer' => [
            fn () => VehicleSubtype::refrigeratedTrailer(),
        ],
        'Skel trailer' => [
            fn () => VehicleSubtype::skelTrailer(),
        ],
        'Tautliner trailer' => [
            fn () => VehicleSubtype::tautlinerTrailer(),
        ],
        'Trailer-mounted crane' => [
            fn () => VehicleSubtype::trailerMountedCrane(),
        ],
        'Trailer mounted vacuum unit' => [
            fn () => VehicleSubtype::trailerMountedVacuumUnit(),
        ],
    ]);

    it('correctly identifies trucks', function (VehicleSubtype $subType, Purchase $kind) {
        $vehicle = new MotorVehicle([
            '@Type' => VehicleType::truck()->value,
            '@Subtype' => $subType->value,
        ]);

        expect($vehicle->purchaseKind())->toEqual($kind);
    })->with([
        'Beaver tail truck' => [
            fn () => VehicleSubtype::beaverTailTruck(),
            fn () => Purchase::rigidTruck45t(),
        ],
        'Cab chassis truck' => [
            fn () => VehicleSubtype::cabChassisTruck(),
            fn () => Purchase::rigidTruck45t(),
        ],
        'Light truck under 4.5t GVM' => [
            fn () => VehicleSubtype::lightTruckUnder4AndAHalfTonsGVM(),
            fn () => Purchase::motorVehicle(),
        ],
        'Tipper truck' => [
            fn () => VehicleSubtype::tipperTruck(),
            fn () => Purchase::rigidTruck45t(),
        ],
        'Trayback truck' => [
            fn () => VehicleSubtype::traybackTruck(),
            fn () => Purchase::rigidTruck45t(),
        ],
        'Vacuum truck' => [
            fn () => VehicleSubtype::vacuumTruck(),
            fn () => Purchase::rigidTruck45t(),
        ],
        'Water truck' => [
            fn () => VehicleSubtype::waterTruck(),
            fn () => Purchase::rigidTruck45t(),
        ],
        'Prime mover' => [
            fn () => VehicleSubtype::primeMover(),
            fn () => Purchase::primeMover(),
        ],
    ]);
});
