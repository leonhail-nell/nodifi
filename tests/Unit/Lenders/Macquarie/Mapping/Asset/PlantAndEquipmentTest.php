<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset\PlantAndEquipment;
use App\Models\Application\Purchase;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps plant and equipment asset', function () {
    expect(
        PlantAndEquipment::fromPurchase($this->application->purchases->first())->toArray()
    )->toMatchSnapshot();
});

it('maps purchase with empty values', function () {
    $this->application->purchases()->delete();

    $this->application->purchases()->save(
        Purchase::factory()->null()->make()
    );

    $plantAndEquipment = PlantAndEquipment::fromPurchase($this->application->purchases->first())->toArray();

    $this->assertIsNotString($plantAndEquipment['serial_num']);

    expect($plantAndEquipment)->toEqualCanonicalizing([
        'model_num' => null,
        'description' => null,
        'valuation' => '0.00',
        'serial_num' => null,
    ]);
});
