<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\DuplicateScenarioController;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->scenario = CommercialScenario::factory()
        ->for($this->application)
        ->withEntity()
        ->withEntity()
        ->create();
});

describe(DuplicateScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        postJson(route('api.v2.applications.forms.commercial-scenarios.duplicate', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertForbidden();
    });

    it('duplicates a scenario', function () {
        postJson(route('api.v2.applications.forms.commercial-scenarios.duplicate', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())->id->not->toBe($this->scenario->id);

                expect(CommercialScenario::count())->toBe(2);

                expect($newScenario = CommercialScenario::find($response->json('id')))
                    ->commercialScenarioEntities->toHaveCount(2)
                    ->name->toBe($this->scenario->name.' (copy)')
                    ->description->toBe($this->scenario->description)
                    ->security_comments->toBe($this->scenario->security_comments)
                    ->proposed_credit_conditions->toBe($this->scenario->proposed_credit_conditions)
                    ->proposed_pricing->toBe($this->scenario->proposed_pricing)
                    ->recommendations->toBe($this->scenario->recommendations);

                expect($newScenario->commercialScenarioEntities->first())
                    ->facilities->toArray()->toEqualCanonicalizing($this->scenario->commercialScenarioEntities->first()->facilities->toArray())
                    ->securities->toArray()->toEqualCanonicalizing($this->scenario->commercialScenarioEntities->first()->securities->toArray());

                expect($newScenario->commercialScenarioEntities->last())
                    ->facilities->toArray()->toEqualCanonicalizing($this->scenario->commercialScenarioEntities->first()->facilities->toArray())
                    ->securities->toArray()->toEqualCanonicalizing($this->scenario->commercialScenarioEntities->first()->securities->toArray());
            });
    });
});
