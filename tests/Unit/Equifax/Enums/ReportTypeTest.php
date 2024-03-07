<?php

declare(strict_types=1);

use App\Equifax\Enums\ReportType;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)
    ->group('Equifax', 'Equifax-Enums');

it('returns proper enum value for report type', function (
    $enum,
    $expected,
) {
    expect($enum->value)->toBe($expected);
})->with([
    [ReportType::PpsrSearch, 'PPSR Search'],
    [ReportType::ScoreSeeker, 'Score Seeker'],
]);
