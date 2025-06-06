<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\BankStatements\Http\Controllers\RevokeBankStatementRequestController;
use App\Features\BankStatements;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('BankStatements');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->business = Business::factory()
        ->for($this->application)
        ->create([
            'business_legal_name' => 'Business One',
        ]);

    $this->director = Person::factory()
        ->director()
        ->create([
            'first_name' => 'Director',
            'middle_name' => null,
            'last_name' => 'One',
            'mobile_phone' => '0400000001',
            'email' => 'director.one@business.dev',
        ]);

    AddApplicationPart::make($this->application)
        ->add($this->business)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->director)
        ->as(Kinds\Part::director())
        ->to($this->business)
        ->save();

    $this->anotherDirector = Person::factory()
        ->director()
        ->create([
            'first_name' => 'Director',
            'middle_name' => null,
            'last_name' => 'Three',
            'mobile_phone' => '0400000003',
            'email' => 'director.three@business.dev',
        ]);

    AddApplicationPart::make($this->application)
        ->add($this->anotherDirector)
        ->as(Kinds\Part::director())
        ->to($this->business)
        ->save();

    $this->bankStatementRequest = BankStatementRequest::sendToIndividualOnApplication($this->director, $this->application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$this->anotherDirector]));
});

describe(RevokeBankStatementRequestController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.applications.enablement.bank-statements.revoke', [
            'application' => $this->application->guid,
            'bankStatementRequest' => $this->bankStatementRequest->id,
        ]))->assertUnauthorized();
    });

    it('revokes bank statement request', function () {
        Passport::actingAs($this->actor);

        $this->actor->features()->activate(BankStatements::class);

        postJson(route('api.v2.applications.enablement.bank-statements.revoke', [
            'application' => $this->application->guid,
            'bankStatementRequest' => $this->bankStatementRequest->id,
        ]))->assertNoContent();
    });
});
