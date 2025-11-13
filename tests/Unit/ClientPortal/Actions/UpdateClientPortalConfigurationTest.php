<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Actions\UpdateClientPortalConfiguration;
use App\ClientPortal\Data\BankStatementInput;
use App\DocumentCollection\Data\Requests\RequestedDocumentData;
use App\DocumentCollection\Data\Requests\SubjectData;
use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationUser;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Person;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(UpdateClientPortalConfiguration::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->people()->first();
        $this->business = $this->application->businesses()->first();

        $this->user = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($this->user, [
            'person_id' => $this->person->id,
            'fact_find_enabled' => false,
        ]);

        $this->action = app(UpdateClientPortalConfiguration::class);
    });

    it('successfully updates fact find enabled status to true', function () {
        $bankStatementInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect([$this->person])
        );

        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: true,
            bankStatementRequests: collect([$bankStatementInput]),
            documentCollectionEnabled: false,
            individuals: collect(),
            entities: collect(),
        );

        $applicationUser = ApplicationUser::where('application_id', $this->application->id)
            ->where('person_id', $this->person->id)
            ->first();

        expect($applicationUser->fact_find_enabled)->toBeTrue();
    });

    it('successfully updates fact find enabled status to false', function () {
        ApplicationUser::where('application_id', $this->application->id)
            ->where('person_id', $this->person->id)
            ->update(['fact_find_enabled' => true]);

        $bankStatementInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect([$this->person])
        );

        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: false,
            bankStatementRequests: collect([$bankStatementInput]),
            documentCollectionEnabled: false,
            individuals: collect(),
            entities: collect(),
        );

        $applicationUser = ApplicationUser::where('application_id', $this->application->id)
            ->where('person_id', $this->person->id)
            ->first();

        expect($applicationUser->fact_find_enabled)->toBeFalse();
    });

    it('creates bank statement requests through SaveBankStatementRequests action', function () {
        $bankStatementInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::OneHundredAndEightyDays,
            business: $this->business
        );

        $initialCount = BankStatementRequest::where('application_id', $this->application->id)->count();

        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: true,
            bankStatementRequests: collect([$bankStatementInput]),
            documentCollectionEnabled: false,
            individuals: collect(),
            entities: collect(),
        );

        expect(BankStatementRequest::where('application_id', $this->application->id)->count())
            ->toBe($initialCount + 1);
    });

    it('handles multiple bank statement requests', function () {
        $individualInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect([$this->person])
        );

        $businessInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::ThreeHundredAndSixtyFiveDays,
            business: $this->business
        );

        $initialCount = BankStatementRequest::where('application_id', $this->application->id)->count();

        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: true,
            bankStatementRequests: collect([$individualInput, $businessInput]),
            documentCollectionEnabled: false,
            individuals: collect(),
            entities: collect(),
        );

        expect(BankStatementRequest::where('application_id', $this->application->id)->count())
            ->toBe($initialCount + 2);
    });

    it('revokes existing bank statement requests when update revoke status is true', function () {
        $existingRequest = BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::NinetyDays)
            ->withIndividualSubjects(collect([$this->person]));

        expect($existingRequest->is_revoked)->toBeNull();

        $revokeInput = new BankStatementInput(
            id: (string) $existingRequest->id,
            updateRevokeStatus: true,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect([$this->person])
        );

        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: false,
            bankStatementRequests: collect([$revokeInput]),
            documentCollectionEnabled: false,
            individuals: collect(),
            entities: collect(),
        );

        expect($existingRequest->fresh()->is_revoked)->toBeTrue();
    });

    it('returns refreshed person instance', function () {
        $bankStatementInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect([$this->person])
        );

        $result = $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: true,
            bankStatementRequests: collect([$bankStatementInput]),
            documentCollectionEnabled: false,
            individuals: collect(),
            entities: collect(),
        );

        expect($result)->toBeInstanceOf(Person::class)
            ->and($result->id)->toBe($this->person->id);
    });

    it('handles empty bank statement requests collection', function () {
        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: true,
            bankStatementRequests: collect(),
            documentCollectionEnabled: false,
            individuals: collect(),
            entities: collect(),
        );

        $applicationUser = ApplicationUser::where('application_id', $this->application->id)
            ->where('person_id', $this->person->id)
            ->first();

        expect($applicationUser->fact_find_enabled)->toBeTrue();
    });

    it('handles empty document collection requests', function () {
        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: true,
            bankStatementRequests: collect(),
            documentCollectionEnabled: true,
            individuals: collect(),
            entities: collect(),
        );

        $applicationUser = ApplicationUser::where('application_id', $this->application->id)
            ->where('person_id', $this->person->id)
            ->first();

        expect($applicationUser->fact_find_enabled)->toBeTrue();
    });

    it('creates a document collection request for an business subject', function () {
        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: true,
            bankStatementRequests: collect(),
            documentCollectionEnabled: true,
            individuals: collect(),
            entities: collect([
                new SubjectData(
                    id: $this->business->id,
                    requestedDocuments: [
                        new RequestedDocumentData(
                            type: DocumentType::Passport,
                            name: '',
                            description: '',
                        ),
                    ],
                ),
            ]),
        );

        $applicationUser = ApplicationUser::where('application_id', $this->application->id)
            ->where('person_id', $this->person->id)
            ->first();

        expect($applicationUser->fact_find_enabled)->toBeTrue();

        expect($this->person->active_document_collection_request)
            ->is_enabled_in_client_portal->toBeTrue()
            ->subjects->count()->toBe(1)
            ->subjects->first()->isForBusiness($this->business)->toBeTrue()
            ->subjects->first()->documents->count()->toBe(1)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::Passport);
    });

    it('creates a document collection request for an individual subject', function () {
        $this->action->__invoke(
            application: $this->application,
            person: $this->person,
            factFindEnabled: true,
            bankStatementRequests: collect(),
            documentCollectionEnabled: true,
            individuals: collect([
                new SubjectData(
                    id: $this->person->id,
                    requestedDocuments: [
                        new RequestedDocumentData(
                            type: DocumentType::Passport,
                            name: '',
                            description: '',
                        ),
                    ],
                ),
            ]),
            entities: collect(),
        );

        $applicationUser = ApplicationUser::where('application_id', $this->application->id)
            ->where('person_id', $this->person->id)
            ->first();

        expect($applicationUser->fact_find_enabled)->toBeTrue();

        expect($this->person->active_document_collection_request)
            ->is_enabled_in_client_portal->toBeTrue()
            ->subjects->count()->toBe(1)
            ->subjects->first()->isForPerson($this->person)->toBeTrue()
            ->subjects->first()->documents->count()->toBe(1)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::Passport);
    });
});
