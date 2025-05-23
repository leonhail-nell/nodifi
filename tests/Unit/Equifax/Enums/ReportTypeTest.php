<?php

declare(strict_types=1);

use App\Equifax\Enums\FormRequest\PermissionType;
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

it('identifies report type of equifax apply', function (
    PermissionType $permissionType,
    $expected,
) {
    expect($permissionType->toReportType())->toBe($expected);
})->with([
    [PermissionType::Consumer, ReportType::Apply],
    [PermissionType::CommercialConsumer, ReportType::ScoreSeeker],
    [PermissionType::ConsumerCommercial, ReportType::ScoreSeeker],
    [PermissionType::Commercial, ReportType::CommercialApply],
]);

it('identifies folder name correctly', function (
    ReportType $reportType,
    $expected,
) {
    expect($reportType)->toFolderName()->toBe($expected);
})->with([
    [ReportType::Apply, 'apply'],
    [ReportType::CompanyBeneficialOwnership, 'cbo'],
    [ReportType::PpsrSearch, 'ppsr'],
    [ReportType::CommercialApply, 'apply'],
]);
