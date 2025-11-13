<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\Http\Controllers\Api\Application\GetCustomerBusinessApplicationController;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetCustomerBusinessApplicationController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->withLoan()->create();

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
        )->assertUnauthorized();
    });

    it('throws if user is not linked to application with person pivot', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->withLoan()->create();

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertForbidden();
    });

    it('returns correct data structure for linked user with fact find enabled', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->id)
                    ->guid->toBe($application->guid)
                    ->status->toBe($application->status?->value)
                    ->roleTree->toBeArray()
                    ->roleTree->hasConsolidatedGroup->toBeBool()
                    ->roleTree->consolidatedGroupName->toBeString()
                    ->roleTree->financialScorecardId->toBeString()
                    ->roleTree->structures->toBeArray()
                    ->bankStatementRequests->toBeArray()
                    ->factFindLocked->toBeFalse()
                    ->showFactFind->toBeTrue()
                    ->createdAt->toBeString();
            });
    });

    it('returns correct data structure for linked user with fact find not enabled', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id, 'fact_find_enabled' => false]);

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->id)
                    ->guid->toBe($application->guid)
                    ->status->toBe($application->status?->value)
                    ->roleTree->toBeArray()
                    ->roleTree->hasConsolidatedGroup->toBeBool()
                    ->roleTree->consolidatedGroupName->toBeString()
                    ->roleTree->financialScorecardId->toBeString()
                    ->roleTree->structures->toBeArray()
                    ->bankStatementRequests->toBeArray()
                    ->factFindLocked->toBeFalse()
                    ->showFactFind->toBeFalse()
                    ->createdAt->toBeString();
            });
    });

    it('filters expired/revoked bank statement requests', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id]);

        $valid = BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
            ->withIndividualSubjects(collect([$person]));

        BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$person]))
            ->revoke();

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertOk()
            ->tap(function (TestResponse $response) use ($valid, $person) {
                expect($response->json('bankStatementRequests'))
                    ->toHaveCount(1)
                    ->{0}->id->toBe($valid->id)
                    ->{0}->subjectNames->toBe($person->name)
                    ->{0}->isCompleted->toBeFalse();
            });
    });

    it('returns correct role tree structure for business application', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $this->actor->id,
            'fact_find_locked' => true,
        ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id]);

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('roleTree'))
                    ->hasConsolidatedGroup->toBeBool()
                    ->consolidatedGroupName->toBeString()
                    ->financialScorecardId->toBeString()
                    ->structures->toBeArray();
            });
    });

    it('provides access to the user if they have a document collection request accessible in client portal', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $this->actor->id,
            'fact_find_locked' => true,
        ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id]);

        DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($person)
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($person)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->create(['is_enabled_in_client_portal' => true]);

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('showDocumentCollection'))->toBeTrue();
            });
    });

    it('prevents access to the user if they do not have an active document collection request accessible in client portal', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $this->actor->id,
            'fact_find_locked' => true,
        ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id]);

        DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($person)
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($person)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->revoked()
            ->create(['is_enabled_in_client_portal' => true]);

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('showDocumentCollection'))->toBeFalse();
            });
    });

    it('prevents access to the user if their active document collection request is not accessible for client portal', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $this->actor->id,
            'fact_find_locked' => true,
        ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id]);

        DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($person)
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($person)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->create(['is_enabled_in_client_portal' => false]);

        getJson(
            uri: route('api.v2.applications.customer.business-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('showDocumentCollection'))->toBeFalse();
            });
    });
});
