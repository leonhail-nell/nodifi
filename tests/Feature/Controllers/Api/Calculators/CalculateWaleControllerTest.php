<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Calculators\CalculateWaleController;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(CalculateWaleController::class, function () {
    it('authenticates the weighted average lease expiry endpoint', function () {
        postJson(
            route('api.v2.calculators.weighted-average-lease-expiry')
        )->assertUnauthorized();
    });

    it('returns the weighted average lease expiry output data', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.weighted-average-lease-expiry'), [
                'name' => 'Wale Calculator',
                'description' => 'This is my cool calculator',
                'leases' => [
                    [
                        'address' => '123 Fake Street',
                        'lettableArea' => '100',
                        'annualRent' => '200000',
                        'remainingTerm' => '1.5',
                    ], [
                        'address' => '22 Fake Street',
                        'lettableArea' => '300',
                        'annualRent' => '100000',
                        'remainingTerm' => '2.5',
                    ],
                ],
            ]
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });

    it('returns handles inputs being null in the request', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.weighted-average-lease-expiry'), [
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
            ]
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });

    it('returns handles leases being null in the request', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.weighted-average-lease-expiry'), [
                'name' => null,
                'description' => null,
                'leases' => null,
            ]
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });
});
