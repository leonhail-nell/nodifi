<?php

declare(strict_types=1);

use App\Equifax\Enums\ConsumerAccountTypeCode;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)
    ->group('Equifax', 'Equifax-Enums');

it('returns proper enum value for consumer account type code', function (
    $enum,
    $expected,
) {
    expect($enum->value)->toBe($expected);
})->with([
    [ConsumerAccountTypeCode::BuyNowPayLaterFacility, 'BF'],
    [ConsumerAccountTypeCode::AutoLoan, 'AL'],
]);
