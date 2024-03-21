<?php

declare(strict_types=1);

use App\Equifax\Enums\CommercialAccountTypeCode;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)
    ->group('Equifax', 'Equifax-Enums');

it('returns proper enum value for commercial account type code', function (
    $enum,
    $expected,
) {
    expect($enum->value)->toBe($expected);
})->with([
    [CommercialAccountTypeCode::SevenDayAccount, '7'],
    [CommercialAccountTypeCode::BridgingFinance, 'BF'],
]);
