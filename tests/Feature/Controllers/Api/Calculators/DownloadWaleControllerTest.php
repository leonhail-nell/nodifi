<?php

declare(strict_types=1);

use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('returns a download response', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.weighted-average-lease-expiry.download'), [
            'name' => 'Cool Calculator',
            'description' => 'I have all the properties',
            'leases' => [
                [
                    'address' => '123 Fake Street',
                    'lettableArea' => '100',
                    'annualRent' => '1000',
                    'remainingTerm' => '1',
                ],
                [
                    'address' => '233 Fake Street',
                    'lettableArea' => '300',
                    'annualRent' => '2000',
                    'remainingTerm' => '2.5',
                ],
            ],
        ])
        ->assertOk()
        ->assertDownload();
})->skip(
    conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
);

it('handles null input data', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.weighted-average-lease-expiry.download'), [
            'name' => null,
            'description' => null,
            'leases' => [
                [
                    'address' => null,
                    'lettableArea' => null,
                    'annualRent' => null,
                    'remainingTerm' => null,
                ],
            ],
        ])
        ->assertOk()
        ->assertDownload();
})->skip(
    conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
);
