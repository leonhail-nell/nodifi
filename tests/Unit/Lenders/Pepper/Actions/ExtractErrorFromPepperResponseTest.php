<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\Actions\ExtractErrorFromPepperResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles bad payloads', function (string $payload) {
    expect(app(ExtractErrorFromPepperResponse::class)->__invoke($payload))->toBe('');
})->with([
    'empty' => '',
    'garbage' => 'asdfa',
    'unknown json' => '{"foo": "bar"}',
]);

it('handles good payloads', function (string $payload, string $expected) {
    expect(app(ExtractErrorFromPepperResponse::class)->__invoke(test()->fixture($payload, false)))->toBe($expected);
})->with([
    'error response' => [
        'payloads/lender-integrations/pepper/pepper-error',
        'Internal Server Error : error submitting request to the service',
    ],
    'credit submission error response' => [
        'payloads/lender-integrations/pepper/pepper-credit-error',
        "Credit submission has failed because of following reasons. Please send corrected payload for submission.\nPlease provide an answer for all Requirement & Objectives questions\nPlease enter Occupation for Test Job\nPlease enter Industry for Test Job\nPlease add Mailing Address\nPlease review the income, liabilities and expenses entered as servicing capacity is below acceptable limits\nTotal Income must be greater than $0\nInterest rate is not within allowed range for submission",
    ],
]);
