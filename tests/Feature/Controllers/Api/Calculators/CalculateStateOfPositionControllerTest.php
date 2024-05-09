<?php

declare(strict_types=1);

use App\Calculators\StatementsOfPosition\Controllers\CalculateStatementOfPositionController;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(CalculateStatementOfPositionController::class, function () {
    it('authenticates the state of position endpoint', function () {
        postJson(
            route('api.v2.calculators.statement-of-position')
        )->assertUnauthorized();
    });

    it('returns the state of position output data', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.statement-of-position'), [
                'name' => 'SOP Calculator',
                'description' => 'This is my cool calculator',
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
            ]
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });

    it('validates the input data', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position'), [
                'name' => '',
                'description' => '',
                'assets' => [
                    [
                        'description' => '',
                        'category' => '',
                        'amount' => null,
                    ],
                ],
                'liabilities' => [
                    [
                        'description' => '',
                        'category' => '',
                        'amount' => null,
                    ],
                ],
            ])
            ->assertBadRequest()
            ->assertValidationFields(
                'assets.0.amount',
                'assets.0.category',
                'assets.0.description',
                'liabilities.0.amount',
                'liabilities.0.category',
                'liabilities.0.description',
            );
    });

    it('handles an empty name and description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position'), [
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
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });
});
