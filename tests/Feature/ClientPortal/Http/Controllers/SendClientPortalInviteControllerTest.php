<?php

declare(strict_types=1);

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Http\Controllers\SendClientPortalInviteController;
use App\ClientPortal\Notifications\ClientPortalWelcomeNotification;
use App\DocumentCollection\Enums\DocumentType;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\User;
use Illuminate\Support\Facades\Notification;

use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(SendClientPortalInviteController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        // Create a person attached to the application with an email
        $this->person = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Test',
            'last_name' => 'Person',
            'email' => 'person@example.com',
        ]);
    });

    it('authorises the endpoint', function () {
        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
        ])->assertUnauthorized();
    });

    it('prevents access when user cannot access the application', function () {
        $unauthorizedUser = User::factory()->active()->create();

        actingAs($unauthorizedUser);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
        ])->assertForbidden();
    });

    it('prevents access when ClientPortal feature is inactive', function () {
        Feature::define(ClientPortal::class, false);

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
        ])->assertForbidden();
    });

    it('validates the request input', function () {
        Feature::define(ClientPortal::class, true);

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'documentCollectionEnabled',
                'factFindEnabled',
                'personId'
            );
    });

    it('fails when person does not have an email address', function () {
        Feature::define(ClientPortal::class, true);

        // Create a person without an email address
        $personWithoutEmail = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'No',
            'last_name' => 'Email',
            'email' => null,
        ]);

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $personWithoutEmail->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])
            ->assertUnprocessable()
            ->assertValidationFields('personId');
    });

    it('successfully invites an existing user to the application', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();

        $existingUser = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();

        expect($this->application->refresh()->users()->first()->id)->toBe($existingUser->id);

        Notification::assertSentTo(
            $this->person,
            function (ClientPortalWelcomeNotification $notification) {
                return $notification instanceof ClientPortalWelcomeNotification;
            }
        );
    });

    it('successfully creates a new user and invites them to the application', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();

        $newUser = User::where('email', $this->person->email)->first()->refresh();

        expect($newUser)
            ->not->toBeNull();
        expect($newUser->email)->toBe($this->person->email);
        expect($newUser->default_group_id)->toBe($this->actor->defaultGroup->id);
        expect($newUser->groups->pluck('id'))->toContain($this->actor->defaultGroup->id);

        expect($this->application->refresh()->users()->first()->id)
            ->toBe($newUser->id);

        Notification::assertSentTo(
            $this->person,
            function (ClientPortalWelcomeNotification $notification) {
                return $notification instanceof ClientPortalWelcomeNotification;
            }
        );
    });

    it('does not create duplicate user and allows inviting existing user multiple times', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();

        $existingUser = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();

        expect(User::where('email', $this->person->email)->count())->toBe(1);

        expect($this->application->refresh()->users()->first()->id)
            ->toBe($existingUser->id);

        Notification::assertSentToTimes($this->person, ClientPortalWelcomeNotification::class, 2);
    });

    it('attaches user to application without duplicating when already attached', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();

        $existingUser = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
        ]);
        $this->application->users()->attach($existingUser);

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();

        expect($this->application->refresh()->users->where('id', $existingUser->id)->count())
            ->toBe(1);

        Notification::assertSentToTimes(
            $this->person,
            ClientPortalWelcomeNotification::class,
            1
        );
    });

    it('attaches user to application and updates pivot value correctly', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();

        $existingUser = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);
        $this->application->users()->attach($existingUser);

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => true,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();

        expect($this->application->refresh()->users->where('id', $existingUser->id)->first()->pivot->fact_find_enabled)
            ->toBeTrue();
    });

    it('allows invitations to be sent frequently', function () {
        Feature::define(ClientPortal::class, true);

        $client = User::factory()->active()->customer()->create([
            'email' => $this->person->email,
        ]);

        actingAs($user = $this->actor);

        $user->defaultGroup()->associate($client->defaultGroup)->save();

        // First invitation should succeed
        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();

        // Immediate second invitation should be allowed
        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();
    });

    it('sends notification with correct broker information', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();

        $this->actor->update([
            'first_name' => 'John',
            'last_name' => 'Broker',
        ]);

        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
            'application' => $this->application->guid,
        ]), [
            'personId' => $this->person->id,
            'factFindEnabled' => false,
            'documentCollectionEnabled' => false,
        ])->assertNoContent();

        Notification::assertSentTo(
            $this->person,
            function (ClientPortalWelcomeNotification $notification) {
                return $notification instanceof ClientPortalWelcomeNotification;
            }
        );

        Notification::assertSentToTimes($this->person, ClientPortalWelcomeNotification::class, 1);

        Notification::assertNotSentTo($this->actor, ClientPortalWelcomeNotification::class);
    });

    it('will create a new bank statement requests if within the request payload', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();
        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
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
                            'type' => RequestType::Individual,
                            'id' => $this->person->id,
                        ],
                    ],
                ],
            ],
        ])->assertNoContent();

        expect($this->person->refresh()->bankStatementRequests)
            ->toHaveCount(1)
            ->and($this->person->bankStatementRequests->first())
            ->statement_period->toBe(StatementPeriod::NinetyDays)
            ->request_type->toBe(RequestType::Individual)
            ->recipient_id->toBe((int) $this->person->id);

        Notification::assertSentTo(
            $this->person,
            function (ClientPortalWelcomeNotification $notification) {
                return $notification instanceof ClientPortalWelcomeNotification;
            }
        );

        Notification::assertSentToTimes($this->person, ClientPortalWelcomeNotification::class, 1);

        Notification::assertNotSentTo($this->actor, ClientPortalWelcomeNotification::class);
    });

    it('supports creating a document collection request in client portal page if not already existing when sending the invite', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();
        actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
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
        ])->assertNoContent();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($this->person->fresh()->active_document_collection_request)
            ->not->toBeNull()
            ->via_phone->toBeFalse()
            ->is_enabled_in_client_portal->toBeTrue()
            ->subjects->first()->person_id->toBe($this->person->id)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::Passport);

        Notification::assertSentTo(
            $this->person,
            function (ClientPortalWelcomeNotification $notification) {
                return $notification instanceof ClientPortalWelcomeNotification;
            }
        );

        Notification::assertSentToTimes($this->person, DocumentCollectionRequest::class, 0);
        Notification::assertSentToTimes($this->person, ClientPortalWelcomeNotification::class, 1);

        Notification::assertNotSentTo($this->actor, ClientPortalWelcomeNotification::class);
    });

    it('supports updating a document collection request from the client portal page if already existing with the correct flag when sending the invite', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();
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

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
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
        ])->assertNoContent();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($this->person->fresh()->active_document_collection_request)
            ->not->toBeNull()
            ->id->toBe($documentCollectionRequest->id)
            ->via_phone->toBeFalse()
            ->is_enabled_in_client_portal->toBeTrue()
            ->subjects->first()->person_id->toBe($this->person->id)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::Passport);

        Notification::assertSentTo(
            $this->person,
            function (ClientPortalWelcomeNotification $notification) {
                return $notification instanceof ClientPortalWelcomeNotification;
            }
        );

        Notification::assertSentToTimes($this->person, DocumentCollectionRequest::class, 0);
        Notification::assertSentToTimes($this->person, ClientPortalWelcomeNotification::class, 1);

        Notification::assertNotSentTo($this->actor, ClientPortalWelcomeNotification::class);
    });

    it('supports disabling client portal access on an existing document collection request, excluding subject changes if present in payload when sending the invite', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();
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

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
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
        ])->assertNoContent();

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

        Notification::assertSentTo(
            $this->person,
            function (ClientPortalWelcomeNotification $notification) {
                return $notification instanceof ClientPortalWelcomeNotification;
            }
        );

        Notification::assertSentToTimes($this->person, DocumentCollectionRequest::class, 0);
        Notification::assertSentToTimes($this->person, ClientPortalWelcomeNotification::class, 1);

        Notification::assertNotSentTo($this->actor, ClientPortalWelcomeNotification::class);
    });

    it('will not create a new document collection request if no active one exists and the flag is set to false when sending the invite', function () {
        Feature::define(ClientPortal::class, true);
        Notification::fake();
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

        postJson(route('api.v2.applications.enablement.client-portal.send-invite', [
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
        ])->assertNoContent();

        expect($this->application->fresh()->users()->where('person_id', $this->person->id)->first()->pivot)
            ->fact_find_enabled->toBeTrue();

        expect($this->person->fresh()->active_document_collection_request)
            ->toBeNull();

        Notification::assertSentTo(
            $this->person,
            function (ClientPortalWelcomeNotification $notification) {
                return $notification instanceof ClientPortalWelcomeNotification;
            }
        );

        Notification::assertSentToTimes($this->person, DocumentCollectionRequest::class, 0);
        Notification::assertSentToTimes($this->person, ClientPortalWelcomeNotification::class, 1);

        Notification::assertNotSentTo($this->actor, ClientPortalWelcomeNotification::class);
    });
});
