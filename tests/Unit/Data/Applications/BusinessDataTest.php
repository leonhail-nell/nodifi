<?php

declare(strict_types=1);

use App\Data\Applications\BusinessData;
use App\Models\Application\Business;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct business data', function () {
    $business = Business::factory()->primaryCompanyBusiness()->withApplication()->create([
        'abn_number' => null,
        'date_registered_abn' => null,
        'date_registered_gst' => null,
    ]);

    $businessTest = BusinessData::from($business);

    $this->assertInstanceOf(BusinessData::class, $businessTest);
});
