<?php

declare(strict_types=1);

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Data\Responses\ClientPortalConfigurationData;
use App\ClientPortal\Http\Controllers\GetClientPortalConfigurationController;
use App\DocumentCollection\Enums\DocumentType as EnumsDocumentType;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetClientPortalConfigurationController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->consumerJoint()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->peopleOnPartTree()->first();
    });

    it('authorises the endpoint', function () {
        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertUnauthorized();
    });

    it('prevents access when user cannot access the application', function () {
        $unauthorizedUser = User::factory()->active()->create();

        actingAs($unauthorizedUser);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertForbidden();
    });

    it('prevents access when ClientPortal feature is inactive', function () {
        Feature::define(ClientPortal::class, false);

        actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertForbidden();
    });

    it('returns 404 when person does not exist', function () {
        Feature::define(ClientPortal::class, true);

        actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => 99999,
        ]))->assertNotFound();
    });

    it('returns 404 when application does not exist', function () {
        Feature::define(ClientPortal::class, true);

        actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => 'non-existent-guid',
            'person' => $this->person->id,
        ]))->assertNotFound();
    });

    it('returns configuration with correct data structure', function () {
        Feature::define(ClientPortal::class, true);

        DocumentCollectionRequest::factory()
            ->withApplication($this->application)
            ->withRecipient($this->person)
            ->create();

        actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))
            ->assertOk()
            ->assertJsonStructure(
                ClientPortalConfigurationData::structure()
            );
    });

    it('returns fact find enabled as true when person has fact find enabled', function () {
        Feature::define(ClientPortal::class, true);

        $user = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($user, [
            'person_id' => $this->person->id,
            'fact_find_enabled' => true,
        ]);

        actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertOk();

        expect($response->json('factFindEnabled'))->toBeTrue();
    });

    it('works with different people from the same application', function () {
        Feature::define(ClientPortal::class, true);

        $secondPerson = $this->application->peopleOnPartTree()->skip(1)->first();

        $secondUser = User::factory()->customer()->active()->create([
            'email' => $secondPerson->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($secondUser, [
            'person_id' => $secondPerson->id,
            'fact_find_enabled' => true,
        ]);

        actingAs($this->actor);

        // First person - fact find disabled (no user attached)
        $firstResponse = getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertOk();

        // Second person - fact find enabled
        $secondResponse = getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $secondPerson->id,
        ]))->assertOk();

        expect($firstResponse->json('factFindEnabled'))->toBeFalse();
        expect($secondResponse->json('factFindEnabled'))->toBeTrue();
    });

    it('returns the selectable subjects for a new bank statement request', function () {
        Feature::define(ClientPortal::class, true);
        actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('entities'))
                    ->toHaveCount(2)
                    ->{0}->type->toBe(RequestType::Individual->value)
                    ->{1}->type->toBe(RequestType::Individual->value);
            });
    });

    it('returns any pending or complete existing bank statement requests if they exist on the person', function () {
        Feature::define(ClientPortal::class, true);
        actingAs($this->actor);

        BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
            ->withIndividualSubjects(collect([$this->person]));

        BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$this->person]))
            ->revoke();

        BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$this->person]))
            ->revoke();

        BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::NinetyDays)
            ->withIndividualSubjects(collect([$this->person]));

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('existingRequests'))
                    ->toHaveCount(2)
                    ->{0}->statementPeriod->toBe(StatementPeriod::OneHundredAndEightyDays->value)
                    ->{1}->statementPeriod->toBe(StatementPeriod::NinetyDays->value);
            });
    });

    it('prevents access to person from different application', function () {
        Feature::define(ClientPortal::class, true);

        $otherApplication = Application::factory()->consumerJoint()->create([
            'owner_user_id' => $this->actor->id,
        ]);
        $otherPerson = $otherApplication->peopleOnPartTree()->first();

        actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $otherPerson->id,
        ]))->assertNotFound();
    });

    it('returns any existing document request if they exist on the person', function () {
        Feature::define(ClientPortal::class, true);

        DocumentCollectionRequest::factory()
            ->withApplication($this->application)
            ->withRecipient($this->person)
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($this->person)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->create();

        actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->tap(function (TestResponse $response) {
            expect($response->json('existingDocumentCollectionRequest'))
                ->subjects->toHaveCount(1)
                ->subjects->{0}->isForBusiness->toBeFalse()
                ->subjects->{0}->requestedDocuments->toHaveCount(2)
                ->subjects->{0}->requestedDocuments->{0}->type->toBe(EnumsDocumentType::TaxReturn->value)
                ->subjects->{0}->requestedDocuments->{1}->type->toBe(EnumsDocumentType::Payslips->value)
                ->and($response->json('documentCollectionEnabled'))
                ->toBeFalse();
        });
    });

    it('returns whether the existing document request on the person is accessible in client portal', function () {
        Feature::define(ClientPortal::class, true);

        DocumentCollectionRequest::factory()
            ->withApplication($this->application)
            ->withRecipient($this->person)
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($this->person)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->isEnabledInClientPortal()
            ->create();

        actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->tap(function (TestResponse $response) {
            expect($response->json('documentCollectionEnabled'))
                ->toBeTrue();
        });
    });
});
