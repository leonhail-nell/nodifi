<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\BankStatements\Http\Controllers\UpdateBankStatementRequestController;
use App\Features\BankStatements;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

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
});

describe(UpdateBankStatementRequestController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(route('api.v2.applications.enablement.bank-statements.update', [
            'application' => $this->application->guid,
            'bankStatementRequest' => 'dummy-id',
        ]))->assertUnauthorized();
    });

    it('updates bank statement request', function () {
        Passport::actingAs($this->actor);

        $this->actor->features()->activate(BankStatements::class);

        $anotherDirector = Person::factory()
            ->director()
            ->create([
                'first_name' => 'Director',
                'middle_name' => null,
                'last_name' => 'Two',
                'mobile_phone' => '0400000002',
                'email' => 'director.two@business.dev',
            ]);

        $thirdDirector = Person::factory()
            ->director()
            ->create([
                'first_name' => 'Director',
                'middle_name' => null,
                'last_name' => 'Three',
                'mobile_phone' => '0400000003',
                'email' => 'director.three@business.dev',
            ]);

        AddApplicationPart::make($this->application)
            ->add($anotherDirector)
            ->as(Kinds\Part::director())
            ->to($this->business)
            ->save();

        AddApplicationPart::make($this->application)
            ->add($thirdDirector)
            ->as(Kinds\Part::director())
            ->to($this->business)
            ->save();

        $bankStatementRequest = BankStatementRequest::sendToIndividualOnApplication($anotherDirector, $this->application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$anotherDirector, $thirdDirector]));

        patchJson(route('api.v2.applications.enablement.bank-statements.update', [
            'application' => $this->application->guid,
            'bankStatementRequest' => $bankStatementRequest->id,
        ]), data: [
            'statementPeriod' => 90,
            'requestType' => 'BusinessEntity',
            'business' => $this->business->id,
        ])
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->statement_period->toBe(90)
                    ->request_type->toBe('BusinessEntity');
            });
    });
});
