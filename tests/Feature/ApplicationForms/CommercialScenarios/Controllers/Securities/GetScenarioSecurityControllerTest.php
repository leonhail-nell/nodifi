<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers\Securities;

use App\ApplicationForms\CommercialScenarios\Controllers\Securities\GetScenarioSecurityController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioSecurity;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->scenario = CommercialScenario::factory()
        ->for($this->application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->actor->id,
            ])
        )
        ->hasAttached($this->business = Business::factory()->companyPartner()
            ->for($this->application)
            ->create())
        ->withEntity()
        ->create();

    $this->security = CommercialScenarioSecurity::factory()->create([
        'commercial_scenario_id' => $this->scenario->id,
    ]);

    $this->security->businesses()->sync([$this->business->id]);
});

describe(GetScenarioSecurityController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.show', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioSecurity' => $this->security->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertForbidden();
    });

    it('can get an existing security for a person', function () {
        $person = Person::factory()->create();

        $security = CommercialScenarioSecurity::factory()
            ->create([
                'commercial_scenario_id' => $this->scenario->id,
                'key' => 'S1',
                'description' => 'some description',
                'comments' => 'some comments',
            ]);

        $security->people()->save($person);

        getJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.show', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioSecurity' => $security->id,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(function ($response) use ($security, $person) {
                expect($response->json())
                    ->id->toBe($security->id)
                    ->key->toBe('S1')
                    ->description->toBe('some description')
                    ->descriptionWithKey->toBe('S1. some description')
                    ->comments->toBe('some comments')
                    ->people->toBe([(string) $person->id])
                    ->not->toHaveKey('businessId');
            });
    });

    it('can get an existing security for a business', function () {
        $security = CommercialScenarioSecurity::factory()
            ->create([
                'commercial_scenario_id' => $this->scenario->id,
                'key' => '',
                'description' => 'some description',
                'comments' => 'some comments',
            ]);

        $security->businesses()->save($this->business);

        getJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.show', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioSecurity' => $security->id,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(function ($response) use ($security) {
                expect($response->json())
                    ->id->toBe($security->id)
                    ->key->toBe('')
                    ->description->toBe('some description')
                    ->descriptionWithKey->toBe('some description')
                    ->comments->toBe('some comments')
                    ->businesses->toBe([(string) $this->business->id])
                    ->not->toHaveKey('personId');
            });
    });

    it('can get an existing security for a person and business', function () {
        $person = Person::factory()->create([
            'first_name' => 'Jason',
            'middle_name' => '',
            'last_name' => 'Statham',
        ]);

        $security = CommercialScenarioSecurity::factory()
            ->create([
                'commercial_scenario_id' => $this->scenario->id,
                'key' => 'S1',
                'description' => 'some description',
                'comments' => 'some comments',
            ]);

        $security->people()->save($person);
        $security->businesses()->save($this->business);

        getJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.show', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioSecurity' => $security->id,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(function ($response) use ($security, $person) {
                expect($response->json())
                    ->id->toBe($security->id)
                    ->key->toBe('S1')
                    ->description->toBe('some description')
                    ->descriptionWithKey->toBe('S1. some description')
                    ->comments->toBe('some comments')
                    ->people->toBe([(string) $person->id])
                    ->businesses->toBe([(string) $this->business->id])
                    ->ownerName->toBe('Partner Industries, Jason Statham')
                    ->not->toHaveKey('businessId');
            });
    });
});
