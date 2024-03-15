<?php

declare(strict_types=1);

use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\PermissionTypeCode;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Enums');

it('returns proper enum value for permission type code', function (
    PermissionType $permissionType,
    string $expected,
) {
    expect(PermissionTypeCode::fromRequest($permissionType)->value)->toBe($expected);
})->with([
    'ConsumerCommercial' => [
        PermissionType::ConsumerCommercial,
        'XY',
    ],
    'CommercialConsumer' => [
        PermissionType::CommercialConsumer,
        'YX',
    ],
]);
