<?php

declare(strict_types=1);

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Http\Controllers\UpdateClientPortalConfigurationController;
use App\DocumentCollection\Enums\DocumentType;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\User;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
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
            'documentCollectionEnabled' => false,
            'bankStatementRequests' => [],
        ])->assertUnauthorized();
    });

    it('prevents access when user cannot access the application', function () {
        $unauthorizedUser = User::factory()->active()->create();
        actingAs($unauthorizedUser);

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'documentCollectionEnabled' => false,
            'bankStatementRequests' => [],
        ])->assertForbidden();
    });

    it('validates the request input', function (array $request, array $expectedValidationErrors) {
        actingAs($this->actor);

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
                'documentCollectionEnabled' => false,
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
                'documentCollectionEnabled' => false,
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
                'documentCollectionEnabled' => false,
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
                'documentCollectionEnabled' => false,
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
                'documentCollectionEnabled' => false,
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
        'individual or entity required for docs collection requests' => [
            fn () => [
                'personId' => $this->person->id,
                'factFindEnabled' => true,
                'documentCollectionEnabled' => true,
            ],
            [
                'individuals',
                'entities',
            ],
        ],
    ]);

    it('can update existing configuration with new bank statement request and update the fact find enable flag', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'documentCollectionEnabled' => false,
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
        actingAs($this->actor);

        $bankStatement = BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::NinetyDays)
            ->withIndividualSubjects(collect([$this->person]));

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'documentCollectionEnabled' => false,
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

    it('supports creating a documents collection request in client portal page if not already existing', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'documentCollectionEnabled' => true,
            'individuals' => [
                [
                    'id' => $this->person->id,
                    'requestedDocuments' => [
                        ['type' => DocumentType::Passport],
                    ],
                ],
            ],
        ])->assertOk();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($this->person->fresh()->active_document_collection_request)
            ->not->toBeNull()
            ->via_phone->toBeFalse()
            ->is_enabled_in_client_portal->toBeTrue()
            ->subjects->first()->person_id->toBe($this->person->id)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::Passport);
    });

    it('supports updating a document collection request from the client portal page if already existing with the correct flag', function () {
        actingAs($this->actor);

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($this->application)
            ->withRecipient($this->person)
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($this->person)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->create();

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'documentCollectionEnabled' => true,
            'individuals' => [
                [
                    'id' => $this->person->id,
                    'requestedDocuments' => [
                        ['type' => DocumentType::Passport],
                    ],
                ],
            ],
        ])->assertOk();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($this->person->fresh()->active_document_collection_request)
            ->not->toBeNull()
            ->id->toBe($documentCollectionRequest->id)
            ->via_phone->toBeFalse()
            ->is_enabled_in_client_portal->toBeTrue()
            ->subjects->first()->person_id->toBe($this->person->id)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::Passport);
    });

    it('supports disabling client portal access on an existing document collection request, excluding subject changes if present in payload', function () {
        actingAs($this->actor);

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($this->application)
            ->withRecipient($this->person)
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($this->person)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->create([
                'via_phone' => true,
                'is_enabled_in_client_portal' => true,
            ]);

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'documentCollectionEnabled' => false,
            'individuals' => [
                [
                    'id' => $this->person->id,
                    'requestedDocuments' => [
                        ['type' => DocumentType::Passport],
                    ],
                ],
            ],
        ])->assertOk();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($this->person->fresh()->active_document_collection_request)
            ->not->toBeNull()
            ->id->toBe($documentCollectionRequest->id)
            ->is_enabled_in_client_portal->toBeFalse()
            ->via_phone->toBeTrue()
            ->is_enabled_in_client_portal->toBeFalse()
            ->subjects->first()->person_id->toBe($this->person->id)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::TaxReturn)
            ->subjects->first()->documents->last()->type->toBe(DocumentType::Payslips);
    });

    it('will not create a new document collection request if no active one exists and the flag is set to false', function () {
        actingAs($this->actor);

        DocumentCollectionRequest::factory()
            ->withApplication($this->application)
            ->withRecipient($this->person)
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($this->person)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->revoked()
            ->create([
                'via_phone' => true,
                'is_enabled_in_client_portal' => true,
            ]);

        patchJson(route('api.v2.applications.enablement.client-portal.configuration.update', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'documentCollectionEnabled' => false,
            'individuals' => [
                [
                    'id' => $this->person->id,
                    'requestedDocuments' => [
                        ['type' => DocumentType::Passport],
                    ],
                ],
            ],
        ])->assertOk();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($this->person->fresh()->active_document_collection_request)
            ->toBeNull();
    });
});
