<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset\MotorVehicle;
use App\Models\Application\Purchase;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps motor vehicle asset', function () {
    expect(
        MotorVehicle::fromPurchase($this->application->purchases->first())->toArray()
    )->toMatchSnapshot();
});

it('maps purchase with empty values', function () {
    $this->application->purchases()->delete();

    $this->application->purchases()->save(
        Purchase::factory()->null()->make()
    );

    $motorVehicle = MotorVehicle::fromPurchase($this->application->purchases->first())->toArray();

    $this->assertIsNotString($motorVehicle['odometer_reading']);

    expect($motorVehicle)->toEqualCanonicalizing([
        'body_type' => null,
        'engine_num' => null,
        'make' => null,
        'model' => null,
        'registration_num' => null,
        'retail_value' => '0.00',
        'nvic' => null,
        'odometer_reading' => null,
        'use_glasses_flag' => false,
    ]);
});

it('maps glasses guide correctly', function () {
    expect($this->application->purchases->first()->nvic)->not->toBeEmpty();
    expect(MotorVehicle::fromPurchase($this->application->purchases->first())->toArray()['use_glasses_flag'])->toBeTrue();
});
