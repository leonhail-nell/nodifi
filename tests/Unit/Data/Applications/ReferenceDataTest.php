<?php

declare(strict_types=1);

use App\Data\Applications\ReferenceData;
use App\Models\Application\Reference;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct reference data', function () {
    $reference = Reference::factory()->accountant()->withApplication()->create([
        'address_id' => null,
        'relationship' => null,
        'business_name' => null,
    ]);

    $referenceData = ReferenceData::from($reference);

    $this->assertInstanceOf(ReferenceData::class, $referenceData);
});
