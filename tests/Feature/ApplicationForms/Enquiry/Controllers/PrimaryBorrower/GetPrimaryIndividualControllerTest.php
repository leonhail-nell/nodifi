<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Responses\PersonData;
use App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower\GetPrimaryIndividualController;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Feature::define(CommercialSoleTrader::class, true);

    $this->actor = $this->resolveActor('user_manager');

    $this->application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->people()->save(
        $this->primaryBorrower = Person::factory()->primaryPerson()->applicant()->withCurrentOccupancy()->create()
    );
});

describe(GetPrimaryIndividualController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.individual.show', [
                'application' => $this->application,
            ])
        )->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        actingAs($this->resolveActor('user'));

        getJson(
            route('api.v2.applications.forms.enquiry.individual.show', [
                'application' => $this->application,
            ])
        )->assertForbidden();
    });

    it('prevents hitting the endpoint when CommercialSoleTrader feature is disabled', function () {
        Feature::define(CommercialSoleTrader::class, false);

        actingAs($this->actor);

        getJson(
            route('api.v2.applications.forms.enquiry.individual.show', [
                'application' => $this->application,
            ]),
        )->assertForbidden();
    });

    it('returns an error if not commercial application', function () {
        actingAs($this->actor);
        
        getJson(
            route('api.v2.applications.forms.enquiry.individual.show', [
                'application' => Application::factory()->commercialIndividual()->create([
                    'owner_user_id' => $this->actor->id,
                ]),
            ]),
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('application');
    });

    it('returns an error if no primary applicant on the commercial application', function () {
        actingAs($this->actor);
        
        getJson(
            route('api.v2.applications.forms.enquiry.individual.show', [
                'application' => Application::factory()->commercialLending()->withLoan()->create([
                    'owner_user_id' => $this->actor->id,
                ]),
            ]),
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('application');
    });

    it('returns primary individual data in the correct format', function () {
        actingAs($this->actor);
        
        getJson(
            route('api.v2.applications.forms.enquiry.individual.show', [
                'application' => $this->application,
            ]),
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonData::class)
                    ->and($response->json())
                    ->id->toBe($this->primaryBorrower->id);
            });
    });
});
