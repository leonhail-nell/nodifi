<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Calculators;

use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('returns a download response', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.statement-of-position.download'), [
            'name' => 'Sam Greenwood',
            'description' => 'Position for Mr. Greenwood',
            'assets' => [
                [
                    'description' => '123 Fake Street Adelaide SA 5000',
                    'category' => 'Property',
                    'amount' => 1_000_000,
                ],
            ],
            'liabilities' => [
                [
                    'description' => 'Mortgage for 123 Fake Street Adelaide SA 5000',
                    'category' => 'Mortgages',
                    'amount' => 400_000,
                ],
            ],
        ])
        ->assertOk()
        ->assertDownload();
})->skip(
    conditionOrMessage: getenv('GITHUB_ACTIONS') === 'true',
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable'
);

it('validates input data', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.statement-of-position.download'), [
            'name' => '',
            'description' => '',
            'assets' => [
                [
                    'description' => '123 Fake Street Adelaide SA 5000',
                    'category' => 'Property',
                    'amount' => 1_000_000,
                ],
            ],
            'liabilities' => [
                [
                    'description' => 'Mortgage for 123 Fake Street Adelaide SA 5000',
                    'category' => 'Mortgages',
                    'amount' => 400_000,
                ],
            ],
        ])
        ->assertBadRequest()
        ->assertValidationFields('name', 'description');
});
