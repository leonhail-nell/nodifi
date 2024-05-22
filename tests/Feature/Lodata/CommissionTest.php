<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Lodata\Models\Commission as OdataCommission;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('correctly sets padding length for reference field', function () {
    expect(OdataCommission::make())->reference->dump()->toHaveLength(8);
});

it('correctly sets padding format for reference field', function () {
    expect(OdataCommission::make([
        'reference' => 1001,
    ]))->reference->toBe('00001001');
});
