<?php

declare(strict_types=1);

use App\Equifax\Enums\ScoreSeekerReportType;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)
    ->group('Equifax', 'Equifax-Enums');

it('returns proper enum value for score seeker report type', function (
    $enum,
    $expected,
) {
    expect($enum->value)->toBe($expected);
})->with([
    [ScoreSeekerReportType::WhatIf, 'what-if'],
    [ScoreSeekerReportType::Behavioural, 'behavioural'],
]);
