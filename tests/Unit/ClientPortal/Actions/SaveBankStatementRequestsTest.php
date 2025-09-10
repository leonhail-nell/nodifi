<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Actions\SaveBankStatementRequests;
use App\ClientPortal\Data\BankStatementInput;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(SaveBankStatementRequests::class, function () {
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

        $this->application->users()->attach($this->user, ['person_id' => $this->person->id]);

        $this->action = app(SaveBankStatementRequests::class);
    });

    it('successfully creates bank statement request for individual', function () {
        $bankStatementInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect([$this->person])
        );

        $this->action->__invoke($this->application, $this->person, collect([$bankStatementInput]));

        expect(BankStatementRequest::where('application_id', $this->application->id)
            ->where('recipient_id', $this->person->id)
            ->exists()
        )->toBeTrue();
    });

    it('successfully creates bank statement request for business', function () {
        $bankStatementInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::OneHundredAndEightyDays,
            business: $this->business
        );

        $this->action->__invoke($this->application, $this->person, collect([$bankStatementInput]));

        expect(BankStatementRequest::where('application_id', $this->application->id)
            ->where('recipient_id', $this->person->id)
            ->exists()
        )->toBeTrue();
    });

    it('successfully revokes existing bank statement request', function () {
        $existingRequest = BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::NinetyDays)
            ->withIndividualSubjects(collect([$this->person]));

        expect($existingRequest->is_revoked)->toBeNull();

        $bankStatementInput = new BankStatementInput(
            id: (string) $existingRequest->id,
            updateRevokeStatus: true,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect([$this->person])
        );

        $this->action->__invoke($this->application, $this->person, collect([$bankStatementInput]));

        expect($existingRequest->fresh()->is_revoked)->toBeTrue();
    });

    it('handles multiple bank statement inputs with mixed operations', function () {
        $existingRequest = BankStatementRequest::sendToIndividualOnApplication($this->person, $this->application)
            ->forPeriod(StatementPeriod::NinetyDays)
            ->withIndividualSubjects(collect([$this->person]));

        $revokeInput = new BankStatementInput(
            id: (string) $existingRequest->id,
            updateRevokeStatus: true,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect([$this->person])
        );

        $createInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::ThreeHundredAndSixtyFiveDays,
            business: $this->business
        );

        $this->action->__invoke($this->application, $this->person, collect([$revokeInput, $createInput]));

        expect($existingRequest->fresh()->is_revoked)->toBeTrue();
        expect(BankStatementRequest::where('application_id', $this->application->id)->count())
            ->toBe(2);
    });

    it('throws exception when invalid subjects provided', function () {
        $bankStatementInput = new BankStatementInput(
            id: null,
            updateRevokeStatus: false,
            statementPeriod: StatementPeriod::NinetyDays,
            individuals: collect(),
            business: null
        );

        $this->action->__invoke($this->application, $this->person, collect([$bankStatementInput]));
    })->throws(RuntimeException::class, 'Invalid subjects provided');
});
