<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\IdentityData;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps identity correctly', function () {
    expect(IdentityData::fromPpsrFormRequest(new FakePpsrRequest([
        'clientReference' => 'test-client-reference',
        'clientCode' => 'test-client-code',
        'businessUnitCode' => '123',
        'securityCode' => 'test-security-code',
    ])))
        ->clientReference->toBe('test-client-reference')
        ->clientCode->toBe('test-client-code')
        ->businessUnitCode->toBe('123')
        ->securityCode->toBe('test-security-code')
        ->version->toBe(1)
        ->toArray()
        ->toMatchSnapshot();
});
