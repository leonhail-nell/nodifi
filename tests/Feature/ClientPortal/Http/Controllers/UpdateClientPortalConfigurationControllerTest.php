<?php

declare(strict_types=1);

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Http\Controllers\UpdateClientPortalConfigurationController;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\User;
use Laravel\Passport\Passport;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateClientPortalConfigurationController::class, function () {
    beforeEach(function () {
        Feature::define(ClientPortal::class, true);

        $this->application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);
        $this->person = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Test',
            'last_name' => 'Person',
            'email' => 'person@example.com',
        ]);

        $this->application->users()->syncWithPivotValues(
            User::factory()->active()->create(),
            [
                'person_id' => $this->person->id,
                'fact_find_enabled' => false,
            ],
            false
        );
    });

    it('authorises the endpoint', function () {
        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'bankStatementRequests' => [],
        ])->assertUnauthorized();
    });

    it('prevents access when user cannot access the application', function () {
        $unauthorizedUser = User::factory()->active()->create();
        Passport::actingAs($unauthorizedUser);

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'bankStatementRequests' => [],
        ])->assertForbidden();
    });

    it('validates the request input', function (array $request, array $expectedValidationErrors) {
        Passport::actingAs($this->actor);

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), $request)
            ->assertUnprocessable()
            ->assertJsonValidationErrors($expectedValidationErrors);
    })->with([
        'Empty request payload' => [
            fn () => [],
            [
                'personId',
                'factFindEnabled',
            ],
        ],
        'Without revoked value when id provided' => [
            fn () => [
                'personId' => $this->person->id,
                'factFindEnabled' => true,
                'bankStatementRequests' => [
                    [
                        'id' => 'some-id',
                    ],
                ],
            ],
            [
                'bankStatementRequests.0.updateRevokeStatus',
            ],
        ],
        'Without any subjects' => [
            fn () => [
                'personId' => $this->person->id,
                'factFindEnabled' => true,
                'bankStatementRequests' => [
                    [
                        'id' => 'some-id',
                        'updateRevokeStatus' => true,
                        'subjects' => [],
                    ],
                ],
            ],
            [
                'bankStatementRequests.0.subjects',
            ],
        ],
        'Invalid statement period' => [
            fn () => [
                'personId' => $this->person->id,
                'factFindEnabled' => true,
                'bankStatementRequests' => [
                    [
                        'id' => 'some-id',
                        'updateRevokeStatus' => true,
                        'statementPeriod' => 1,
                    ],
                ],
            ],
            [
                'bankStatementRequests.0.statementPeriod',
            ],
        ],
        'Invalid subject type' => [
            fn () => [
                'personId' => $this->person->id,
                'factFindEnabled' => true,
                'bankStatementRequests' => [
                    [
                        'id' => 'some-id',
                        'updateRevokeStatus' => true,
                        'statementPeriod' => StatementPeriod::NinetyDays->value,
                        'subjects' => [
                            ['type' => 'derp', 'id' => $this->person->id],
                        ],
                    ],
                ],
            ],
            [
                'bankStatementRequests.0.subjects.0.type',
            ],
        ],
        'Missing subject id' => [
            fn () => [
                'personId' => $this->person->id,
                'factFindEnabled' => true,
                'bankStatementRequests' => [
                    [
                        'id' => 'some-id',
                        'updateRevokeStatus' => true,
                        'statementPeriod' => StatementPeriod::NinetyDays->value,
                        'subjects' => [
                            [
                                'type' => RequestType::Individual, 'id' => null,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'bankStatementRequests.0.subjects.0.id',
            ],
        ],
    ]);

    it('can update existing configuration with new bank statement request and update the fact find enable flag', function () {
        Passport::actingAs($this->actor);

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'bankStatementRequests' => [
                [
                    'id' => null,
                    'statementPeriod' => StatementPeriod::NinetyDays->value,
                    'subjects' => [
                        [
                            'type' => RequestType::Individual, 'id' => $this->person->id,
                        ],
                    ],
                ],
            ],
        ])->assertOk();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($this->person->bankStatementRequests)
            ->toHaveCount(1)
            ->and($this->person->bankStatementRequests->first())
            ->statement_period->toBe(StatementPeriod::NinetyDays)
            ->request_type->toBe(RequestType::Individual)
            ->recipient_id->toBe((int) $this->person->id);
    });

    it('can revoke an existing bank statement requests on update', function () {
        Passport::actingAs($this->actor);

        $bankStatement = BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::NinetyDays)
            ->withIndividualSubjects(collect([$this->person]));

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'bankStatementRequests' => [
                [
                    'id' => $bankStatement->id,
                    'updateRevokeStatus' => true,
                    'statementPeriod' => StatementPeriod::NinetyDays->value,
                    'subjects' => [
                        ['type' => RequestType::Individual, 'id' => $this->person->id],
                    ],
                ],
            ],
        ])->assertOk();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($bankStatement->refresh())
            ->is_revoked->toBeTrue();
    });
});
