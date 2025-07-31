<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\Actions\ExtractErrorFromWestpacResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('extracts the error', function ($payload, $expectedMessage) {
    $response = $this->xmlFixture($payload);

    expect(app(ExtractErrorFromWestpacResponse::class)->__invoke($response))
        ->toBe($expectedMessage);
})->with([
    [
        'westpac/failed-account-not-activated',
        'Client account is not activated.',
    ],
    [
        'westpac/failed-client-id-invalid',
        'Invalid username or password. Please update your credentials in Integration Settings.',
    ],
    [
        'westpac/failed-invalid-username-or-password',
        'Invalid username or password. Please update your credentials in Integration Settings.',
    ],
    [
        'westpac/invalid',
        null,
    ],
    [
        'westpac/unknown',
        null,
    ],
]);
