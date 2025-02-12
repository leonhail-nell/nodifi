<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\GetScenariosController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
    Passport::actingAs($this->actor);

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

    AddApplicationPart::make($this->application)
        ->add($this->scenario->commercialScenarioEntities->first()->business)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->business)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();
});

describe(GetScenariosController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.index', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('returns the correct data structure with pagination', function () {
        getJson(route('api.v2.applications.forms.commercial-scenarios.index', [
            'page' => 1,
            'per_page' => 25,
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'name',
                        'description',
                        'proposedLending',
                    ],
                ],
            ])
            ->tap(function ($response) {
                expect($response->json('data'))
                    ->toHaveCount(1);

                expect($response->json('meta'))
                    ->current_page->toEqual(1)
                    ->per_page->toEqual(25);
            });
    });
});
