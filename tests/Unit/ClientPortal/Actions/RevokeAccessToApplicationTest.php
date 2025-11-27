<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Actions\RevokeAccessToApplication;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(RevokeAccessToApplication::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Test',
            'last_name' => 'Person',
            'email' => 'person@example.com',
        ]);

        $this->user = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($this->user, ['person_id' => $this->person->id]);

        $this->action = app(RevokeAccessToApplication::class);
    });

    it('successfully revokes access for a person who has access to the application', function () {
        $this->action->__invoke($this->person, $this->application);

        expect($this->application->refresh()
            ->users()
            ->firstWhere('person_id', $this->person->id)
        )->toBeNull();
    });

    it('throws exception when person does not have access to the application', function () {
        $anotherPerson = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Another',
            'last_name' => 'Person',
            'email' => 'another@example.com',
        ]);

        $this->action->__invoke($anotherPerson, $this->application);
    })->throws(RuntimeException::class, 'User for this person does not exist against the application');

    it('successfully revokes access and preserves other users on the application', function () {
        $anotherPerson = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Another',
            'last_name' => 'Person',
            'email' => 'another@example.com',
        ]);

        $anotherUser = User::factory()->customer()->active()->create([
            'email' => $anotherPerson->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()
            ->attach($anotherUser, [
                'person_id' => $anotherPerson->id,
            ]);

        expect($this->application->users()->count())
            ->toBe(2);

        $this->action->__invoke($this->person, $this->application);

        expect($this->application->users()->count())
            ->toBe(1)
            ->and($this->application->users()->where('person_id', $this->person->id)->exists())
            ->toBeFalse();

        expect($anotherUser->fresh())->not()->toBeNull();
    });

    it('successfully revokes access and revokes any existing active document collection request if there is one linked to the client portal', function () {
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

        $this->action->__invoke($this->person, $this->application);

        expect($this->application->users()->count())
            ->toBe(0)
            ->and($this->application->users()->where('person_id', $this->person->id)->exists())
            ->toBeFalse();

        expect($documentCollectionRequest->fresh())
            ->is_revoked->toBeTrue();
    });

    it('does not revoke access and if an existing active document collection request is not linked to the client portal', function () {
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
                'is_enabled_in_client_portal' => false,
            ]);

        $this->action->__invoke($this->person, $this->application);

        expect($this->application->users()->count())
            ->toBe(0)
            ->and($this->application->users()->where('person_id', $this->person->id)->exists())
            ->toBeFalse();

        expect($documentCollectionRequest->fresh())
            ->is_enabled_in_client_portal->toBeFalse()
            ->is_revoked->toBeFalse();
    });

    it('successfully revokes access and removes any non-void bank statement requests for the person that exist', function () {
        $pendingBankStatementRequest = BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::NinetyDays)
            ->withIndividualSubjects(collect([$this->person]));

        $expired = BankStatementRequest::factory()
            ->sentTo($this->person)
            ->forApplication($this->application)
            ->expired()
            ->create();

        $completed = BankStatementRequest::factory()
            ->sentTo($this->person)
            ->forApplication($this->application)
            ->create();

        $completed
            ->callbacks()
            ->save(BankStatementCallback::factory()->withRawData()->create());

        $this->action->__invoke($this->person, $this->application);

        expect($this->application->users()->count())
            ->toBe(0)
            ->and($this->application->users()->where('person_id', $this->person->id)->exists())
            ->toBeFalse();

        expect($pendingBankStatementRequest->fresh())
            ->is_revoked->toBeTrue();

        expect($expired->fresh())
            ->is_revoked->toBeFalse()
            ->is_expired->toBeTrue();

        expect($completed->fresh())
            ->is_revoked->toBeFalse()
            ->is_completed->toBeTrue();
    });
});
