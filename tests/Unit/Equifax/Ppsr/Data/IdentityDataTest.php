<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\IdentityData;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps identity correctly', function () {
    expect(new IdentityData(
        clientReference: 'test-client-reference',
        clientCode: 'test-client-code',
        businessUnitCode: '123',
        securityCode: 'test-security-code',
    ))
        ->version->toBe(1)
        ->toArray()
        ->toMatchSnapshot();
});
