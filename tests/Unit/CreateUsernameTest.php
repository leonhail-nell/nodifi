<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Helpers\TenantUserHelpers;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    // It's unlikely we'll ever have parallel processing of 31 cores, and this is the max allowed.
    $this->setSnowflakeWorkerId(31);

    // Reset the sequence to 0 so the hardcoded snowflake ID assertion is stable.
    $this->resetSnowflakeSequence();

    $this->travelTo('2023-11-22 13:52:00.000 UTC');
});

it('generates usernames as expected', function (string $firstName, string $lastName, string $expected): void {
    expect(TenantUserHelpers::createUsername($firstName, $lastName))->toBe("{$expected}.852470142075138048");
})->with([
    'simple' => ['Michael', 'Dyrynda', 'michael.dyrynda'],
    'apostrophe' => ['John Wayne', "O'Sullivan", 'johnwayne.osullivan'],
    'symbols' => ['D@dgy', 'McDodgef4c3', 'ddgy.mcdodgef4c3'],
    'period' => ['Period.Is', 'Allowed', 'period.is.allowed'],
]);

it('uses a random string if first name is missing', function (): void {
    $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('', 'Last'));
});

it('uses a random string if first name is null', function (): void {
    $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername(null, 'Last'));
});

it('uses a random string if last name is missing', function (): void {
    $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('First', ''));
});

it('uses a random string if last name is null', function (): void {
    $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('First', null));
});

it('uses a random string if both names missing', function (): void {
    $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('', ''));
});

it('uses a random string if both names null', function (): void {
    $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername(null, null));
});

it('uses a random string if names omitted', function (): void {
    $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername());
});
