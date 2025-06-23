<?php

declare(strict_types=1);

use App\User;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

describe('Request Macros', function () {
    it('will throw if the request does not have a user against it', function () {
        withoutExceptionHandling();
        Request::create('/')->authenticatedUser();
    })->throws(RuntimeException::class);

    it('will return the user if the request is authenticated', function () {
        $user = User::factory()->active()->create();
        $request = Request::create('/')
            ->setUserResolver(fn () => $user);

        expect($request->authenticatedUser())->toBe($user);
    });
});

it('gets a date (year, month, and day) in the system timezone, regardless of time and timezone information', function (
    string $systemTimezone,
    string $input,
    string $expected,
) {
    $originalTz = config('app.timezone');

    date_default_timezone_set($systemTimezone);
    config(['app.timezone' => $systemTimezone]);

    $request = Request::create('/', Request::METHOD_POST, [
        'testDate' => $input,
    ]);

    expect($request->localDate('testDate')->toIso8601String())->toBe($expected);

    date_default_timezone_set($originalTz);
    config(['app.timezone' => $originalTz]);
})->with([
    'utc to utc' => [
        'UTC',
        '2026-03-04T00:00:00.000Z',
        '2026-03-04T00:00:00+00:00',
    ],
    'utc to adelaide' => [
        'Australia/Adelaide',
        '2026-03-04T00:00:00.000Z',
        '2026-03-04T00:00:00+10:30',
    ],
    'utc to adelaide in evening' => [
        'Australia/Adelaide',
        '2026-03-04T11:59:59.000Z',
        '2026-03-04T00:00:00+10:30',
    ],
    'adelaide to adelaide' => [
        'Australia/Adelaide',
        '2025-06-22T23:19:44.222Z',
        '2025-06-22T00:00:00+09:30',
    ],
]);
