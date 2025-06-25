<?php

declare(strict_types=1);

use App\BankStatements\Http\Controllers\SendBankStatementRequestController;
use App\BankStatements\Notifications\BankStatementsRequested;
use App\Features\BankStatements;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('BankStatements');

beforeEach(function () {
    Notification::fake();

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

describe(SendBankStatementRequestController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.applications.enablement.bank-statements.send', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();

        Notification::assertNothingSent();
    });

    it('saves bank statement request', function () {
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

        postJson(route('api.v2.applications.enablement.bank-statements.send', [
            'application' => $this->application->guid,
        ]), data: [
            'recipient' => $this->director->id,
            'statementPeriod' => 365,
            'sendToPhone' => true,
            'requestType' => 'Individual',
            'individuals' => [
                $anotherDirector->id,
                $thirdDirector->id,
            ],
            'businesses' => null,
        ])
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->statementPeriod->toBe(365)
                    ->sentViaSms->toBe(true)
                    ->requestType->toBe('Individual')
                    ->subjects->toHaveCount(2);
            });

        Notification::assertSentTo($this->director, BankStatementsRequested::class);
    });
});
