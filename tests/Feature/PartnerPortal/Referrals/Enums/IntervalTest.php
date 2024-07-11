<?php

declare(strict_types=1);

use App\PartnerPortal\Referrals\Enums\Interval;
use Carbon\CarbonImmutable;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('PartnerPortals');

it('correctly identifies date rage if today is before July', function (
    Interval $interval,
    string $start,
    string $end,
) {
    Date::setTestNow('2025-03-10 03:40:21');

    expect($interval)
        ->start()->toBeInstanceOf(CarbonImmutable::class)
        ->start()->toDateTimeString()->toBe($start)
        ->end()->toBeInstanceOf(CarbonImmutable::class)
        ->end()->toDateTimeString()->toBe($end);
})->with([
    'This Financial Year' => [
        Interval::ThisFinancialYear,
        '2024-07-01 00:00:00',
        '2025-03-10 23:59:59',
    ],
    'Last Financial Year' => [
        Interval::LastFinancialYear,
        '2023-07-01 00:00:00',
        '2024-06-30 23:59:59',
    ],
    'This Month' => [
        Interval::ThisMonth,
        '2025-03-01 00:00:00',
        '2025-03-10 23:59:59',
    ],
]);

it('correctly identifies date range if today is July', function (
    Interval $interval,
    string $start,
    string $end,
) {
    Date::setTestNow('2024-07-10 03:40:21');

    expect($interval)
        ->start()->toBeInstanceOf(CarbonImmutable::class)
        ->start()->toDateTimeString()->toBe($start)
        ->end()->toBeInstanceOf(CarbonImmutable::class)
        ->end()->toDateTimeString()->toBe($end);
})->with([
    'This Financial Year' => [
        Interval::ThisFinancialYear,
        '2024-07-01 00:00:00',
        '2024-07-10 23:59:59',
    ],
    'Last Financial Year' => [
        Interval::LastFinancialYear,
        '2023-07-01 00:00:00',
        '2024-06-30 23:59:59',
    ],
    'This Month' => [
        Interval::ThisMonth,
        '2024-07-01 00:00:00',
        '2024-07-10 23:59:59',
    ],
]);

it('correctly identifies date range if today is July onwards', function (
    Interval $interval,
    string $start,
    string $end,
) {
    Date::setTestNow('2024-12-10 03:40:21');

    expect($interval)
        ->start()->toDateTimeString()->toBe($start)
        ->end()->toDateTimeString()->toBe($end);
})->with([
    'This Financial Year' => [
        Interval::ThisFinancialYear,
        '2024-07-01 00:00:00',
        '2024-12-10 23:59:59',
    ],
    'Last Financial Year' => [
        Interval::LastFinancialYear,
        '2023-07-01 00:00:00',
        '2024-06-30 23:59:59',
    ],
    'This Month' => [
        Interval::ThisMonth,
        '2024-12-01 00:00:00',
        '2024-12-10 23:59:59',
    ],
]);
