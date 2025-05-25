<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Models', 'BankStatements');

describe(BankStatementRequest::class, function () {
    it('calculates a request has expired', function () {
        $bsr = BankStatementRequest::factory()
            ->sentTo(Person::factory()->create())
            ->forApplication(Application::factory()->create())
            ->create([
                'expires_at' => Date::create(2000),
            ]);

        expect($bsr->is_expired)->toBeTrue();
    });

    it('can construct a bank statement request for individuals', function () {
        $application = Application::factory()->create();
        $person = Person::factory()->create();

        $request = BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->withIndividualSubjects(collect([$person]));

        expect($request)
            ->toBeInstanceOf(BankStatementRequest::class)
            ->individuals->toContainOnlyInstancesOf(Person::class);
    });

    it('can construct a bank statement request for a business', function () {
        $application = Application::factory()->create();
        $person = Person::factory()->create();
        $business = Business::factory()->create();

        $request = BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->withBusinessSubject($business);

        expect($request)
            ->toBeInstanceOf(BankStatementRequest::class)
            ->business->not->toBeNull();
    });

    it('can change configuration for a bank statement request', function () {
        $application = Application::factory()->create();
        $person = Person::factory()->create();

        $request = BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$person]));

        expect($request)->statement_period->toBe(StatementPeriod::ThreeHundredAndSixtyFiveDays);
    });
});
