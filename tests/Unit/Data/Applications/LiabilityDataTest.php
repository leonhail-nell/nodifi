<?php

declare(strict_types=1);

use App\Data\Applications\LiabilityData;
use App\Models\Application\Liability;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct liability data', function () {
    $liability = Liability::factory()->withApplication()->create([
        'amount_financed' => null,
        'amount_owing' => null,
        'financial_institution' => null,
        'to_be_paid_out' => null,
    ]);

    $liabilityData = LiabilityData::from($liability);

    $this->assertInstanceOf(LiabilityData::class, $liabilityData);
});
