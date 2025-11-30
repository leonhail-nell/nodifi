<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower\MakeIndividualPrimaryBorrowerController;
use App\ApplicationForms\Enquiry\Data\Responses\PrimaryBorrowerData;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user_manager');

    $this->application = Application::factory()
        ->withLoan()
        ->commercialLending()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->saveMany([
        $this->primary = Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
    ]);

    $this->application->people()->save(
        $this->personSpv = Person::factory()->primaryPerson()->soleTrader()->withPrimaryBusinessAddress()->create()
    );

    AddApplicationPart::make($this->application)
        ->add($this->personSpv)
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();
});

describe(MakeIndividualPrimaryBorrowerController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.individual.make-primary', [
                'application' => $this->application->guid,
                'person' => $this->personSpv->id,
            ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        Feature::define(CommercialSoleTrader::class, true);

        actingAs($this->resolveActor('user'));

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.individual.make-primary', [
                'application' => $this->application->guid,
                'person' => $this->personSpv->id,
            ]),
        )
            ->assertForbidden();
    });

    it('prevents a the endpoint if feature flag not set', function () {
        Feature::define(CommercialSoleTrader::class, false);

        actingAs($this->actor);

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.individual.make-primary', [
                'application' => $this->application->guid,
                'person' => $this->personSpv->id,
            ]),
        )
            ->assertForbidden();
    });

    it('allows the user to change the primary borrower to an individual on commercial application', function () {
        Feature::define(CommercialSoleTrader::class, true);

        actingAs($this->actor);

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.individual.make-primary', [
                'application' => $this->application->guid,
                'person' => $this->personSpv->id,
            ]),
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PrimaryBorrowerData::class)
                    ->and($response->json())
                    ->id->toBe($this->personSpv->id);

                expect($this->application->refresh())
                    ->primaryApplicant()->id->toBe($this->personSpv->id);
            });
    });

    it('prevents changing the primary borrower to an individual on non-commercial application', function () {
        Feature::define(CommercialSoleTrader::class, true);

        actingAs($this->actor);

        $application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        $application->businesses()->saveMany([
            Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
        ]);

        $application->people()->save(
            $personSpv = Person::factory()->primaryPerson()->soleTrader()->withPrimaryBusinessAddress()->create()
        );

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.individual.make-primary', [
                'application' => $application->guid,
                'person' => $personSpv->id,
            ]),
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['application']);
    });
});
