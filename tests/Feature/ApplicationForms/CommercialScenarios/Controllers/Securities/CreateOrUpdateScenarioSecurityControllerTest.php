<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers\Securities;

use App\ApplicationForms\CommercialScenarios\Controllers\Securities\CreateOrUpdateScenarioSecurityController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioSecurity;
use App\Models\Application\Person;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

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
        ->hasAttached($this->business = Business::factory()
            ->for($this->application)
            ->create())
        ->withEntity()
        ->create();

    $this->person = Person::factory()
        ->for($this->application)
        ->create();

    $this->security = CommercialScenarioSecurity::factory()->create([
        'commercial_scenario_id' => $this->scenario->id,
    ]);

    $this->security->businesses()->save($this->business);
});

describe(CreateOrUpdateScenarioSecurityController::class, function () {
    it('authorizes the create endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            headers: $this->authenticateAsActor(),
        )->assertForbidden();
    });

    it('authorizes the update endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        $security = CommercialScenarioSecurity::factory()
            ->create([
                'commercial_scenario_id' => $this->scenario->id,
                'key' => '',
                'description' => 'some description',
                'comments' => 'some comments',
            ]);

        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioSecurity' => $security->id,
            ]),
            headers: $this->authenticateAsActor(),
        )->assertForbidden();
    });

    it('can create a new security for an owner', function (string $ownerType, string $ownerId) {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                $ownerType => [$ownerId],
                'description' => 'some description',
                'comments' => 'some comments',
            ],
            headers: $this->authenticateAsActor(),
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($ownerType, $ownerId) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->key->toBe('')
                    ->description->toBe('some description')
                    ->comments->toBe('some comments')
                    ->$ownerType->toBe([$ownerId]);
            });
    })->with([
        'business' => fn () => ['businesses', $this->business->id],
        'person' => fn () => ['people', $this->person->id],
    ]);

    it('can create a new security for an owner without comments', function (string $ownerType, string $ownerId) {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                $ownerType => [$ownerId],
                'description' => 'some description',
                'comments' => null,
            ],
            headers: $this->authenticateAsActor(),
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($ownerType, $ownerId) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->key->toBe('')
                    ->description->toBe('some description')
                    ->comments->toBe('')
                    ->$ownerType->toBe([$ownerId]);
            });
    })->with([
        'business' => fn () => ['businesses', $this->business->id],
        'person' => fn () => ['people', $this->person->id],
    ]);

    it('can update an existing security for an owner', function (string $ownerType, string $ownerId) {
        $otherBusiness = Business::factory()
            ->for($this->application)
            ->create();

        $existingSecurity = CommercialScenarioSecurity::factory()
            ->create([
                'commercial_scenario_id' => $this->scenario->id,
                'key' => '',
                'description' => 'some description',
                'comments' => 'some comments',
            ]);

        $existingSecurity->businesses()->save($otherBusiness);

        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.securities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioSecurity' => $existingSecurity->id,
            ]),
            data: [
                $ownerType => [$ownerId],
                'description' => 'some description',
                'comments' => 'some comments',
            ],
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($ownerType, $ownerId) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->key->toBe('')
                    ->description->toBe('some description')
                    ->comments->toBe('some comments')
                    ->$ownerType->toBe([$ownerId]);
            });
    })->with([
        'business' => fn () => ['businesses', $this->business->id],
        'person' => fn () => ['people', $this->person->id],
    ]);
});
