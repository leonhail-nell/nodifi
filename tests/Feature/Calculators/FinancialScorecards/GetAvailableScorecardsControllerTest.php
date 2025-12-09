<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Enums\CommercialEntityType;
use App\Calculators\FinancialScorecards\Controllers\GetAvailableScorecardsController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);
});

describe(GetAvailableScorecardsController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            route('api.v2.applications.forms.calculators.available-scorecards', [
                'application' => $this->application->guid,
            ])
        )->assertForbidden();
    });

    it('returns scorecards for businesses in the part tree', function () {
        $business = Business::factory()->for($this->application)->create();

        AddApplicationPart::make($this->application)
            ->add($business)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($this->application)
            ->hasAttached($business)
            ->create();

        getJson(
            route('api.v2.applications.forms.calculators.available-scorecards', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveLength(1)
                ->{0}->scorecardId->toBe($scorecard->id)
                ->{0}->entityName->toBe($business->display_name)
                ->{0}->entityType->toBe(CommercialEntityType::Company->value)
            );
    });

    it('returns scorecards for people in the part tree (sole trader)', function () {
        $person = Person::factory()->for($this->application)->create([
            'is_sole_trader' => true,
        ]);

        AddApplicationPart::make($this->application)
            ->add($person)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($this->application)
            ->hasAttached($person)
            ->create();

        getJson(
            route('api.v2.applications.forms.calculators.available-scorecards', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveLength(1)
                ->{0}->scorecardId->toBe($scorecard->id)
                ->{0}->entityName->toBe($person->display_name)
                ->{0}->entityType->toBe(CommercialEntityType::SoleTrader->value)
            );
    });

    it('returns scorecards for people in the part tree (individual)', function () {
        $person = Person::factory()->for($this->application)->create([
            'is_sole_trader' => false,
        ]);

        AddApplicationPart::make($this->application)
            ->add($person)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($this->application)
            ->hasAttached($person)
            ->create();

        getJson(
            route('api.v2.applications.forms.calculators.available-scorecards', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveLength(1)
                ->{0}->scorecardId->toBe($scorecard->id)
                ->{0}->entityName->toBe($person->display_name)
                ->{0}->entityType->toBe(CommercialEntityType::Individual->value)
            );
    });

    it('returns scorecards for both businesses and people sorted by name', function () {
        $business = Business::factory()->for($this->application)->create([
            'business_legal_name' => 'Zebra Corp',
        ]);

        $person = Person::factory()->for($this->application)->create([
            'first_name' => 'Aardvark',
            'is_sole_trader' => false,
        ]);

        AddApplicationPart::make($this->application)
            ->add($business)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($person)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        Calculator::factory()
            ->financialScorecard()
            ->for($this->application)
            ->hasAttached($business)
            ->create();

        Calculator::factory()
            ->financialScorecard()
            ->for($this->application)
            ->hasAttached($person)
            ->create();

        getJson(
            route('api.v2.applications.forms.calculators.available-scorecards', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveLength(2)
                ->{0}->entityName->toContain('Aardvark')
                ->{1}->entityName->toContain('Zebra Corp')
            );
    });

    it('excludes scorecards not in the part tree', function () {
        $businessInTree = Business::factory()->for($this->application)->create();
        $businessNotInTree = Business::factory()->for($this->application)->create();

        AddApplicationPart::make($this->application)
            ->add($businessInTree)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        Calculator::factory()
            ->financialScorecard()
            ->for($this->application)
            ->hasAttached($businessInTree)
            ->create();

        $excludedScorecard = Calculator::factory()
            ->financialScorecard()
            ->for($this->application)
            ->hasAttached($businessNotInTree)
            ->create();

        getJson(
            route('api.v2.applications.forms.calculators.available-scorecards', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveLength(1)
                ->and(collect($response->json())->pluck('scorecardId'))
                ->not->toContain($excludedScorecard->id)
            );
    });

    it('returns empty array when no scorecards exist', function () {
        getJson(
            route('api.v2.applications.forms.calculators.available-scorecards', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveLength(0)
            );
    });
});
