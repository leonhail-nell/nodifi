<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Controllers\GetCommercialEntitiesController;
use App\ApplicationForms\Enquiry\Data\Responses\PrimaryBorrowerData;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Pennant\Feature;
use Laravel\Pennant\Middleware\EnsureFeaturesAreActive;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->saveMany([
        $this->primary = Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
        $this->secondary = Business::factory()->commercialCompany()->withAddress()->create(),
        Business::factory()->companyPartner()->withAddress()->create(),
        Business::factory()->companyTrustee()->withAddress()->create(),
    ]);
});

describe(GetCommercialEntitiesController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.enquiry.commercial-entities', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.commercial-entities', $this->application->guid),
            $this->authenticateAs($this->resolveActor('user_manager'))
        )
            ->assertForbidden();
    });

    it('returns json in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.commercial-entities', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(PrimaryBorrowerData::class)
                    ->and($response->json())
                    ->toHaveCount(3)
                    ->each(fn ($entity) => $entity->id->not->toBe($this->primary->id));
            });
    });

    it('does not include the individual entities which are SPVs on the role tree if feature not enabled', function () {
        Feature::for($this->actor)->deactivate(CommercialSoleTrader::class);

        actingAs($this->actor);

        $this->application->forceFill([
            'type' => ApplicationType::commercialLending(),
        ])->save();

        AddApplicationPart::make($this->application)
            ->add(Person::factory()->soleTrader()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();
            
        AddApplicationPart::make($this->application)
            ->add(Person::factory()->soleTrader()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $this->application->people()->saveMany([
            Person::factory()->create(),
            Person::factory()->create(),
        ]);

        getJson(
            route('api.v2.applications.forms.enquiry.commercial-entities', [
                'application' => $this->application->guid,
            ])
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(PrimaryBorrowerData::class)
                    ->and($response->json())
                    ->toHaveCount(3);
            });
    });

    it('does not include the individual entities which are SPVs on the role tree if not a commercial application', function () {
        Feature::for($this->actor)->activate(CommercialSoleTrader::class);

        actingAs($this->actor);

        AddApplicationPart::make($this->application)
            ->add(Person::factory()->soleTrader()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();
            
        AddApplicationPart::make($this->application)
            ->add(Person::factory()->soleTrader()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $this->application->people()->saveMany([
            Person::factory()->create(),
            Person::factory()->create(),
        ]);

        getJson(
            route('api.v2.applications.forms.enquiry.commercial-entities', [
                'application' => $this->application->guid,
            ])
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(PrimaryBorrowerData::class)
                    ->and($response->json())
                    ->toHaveCount(3);
            });
    });

    it('includes individual entities which are SPVs on the role tree when a commercial application', function () {
        Feature::for($this->actor)->activate(CommercialSoleTrader::class);

        $this->application->forceFill([
            'type' => ApplicationType::commercialLending(),
        ])->save();

        actingAs($this->actor);

        AddApplicationPart::make($this->application)
            ->add(Person::factory()->soleTrader()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();
            
        AddApplicationPart::make($this->application)
            ->add(Person::factory()->soleTrader()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $this->application->people()->saveMany([
            Person::factory()->create(),
            Person::factory()->create(),
        ]);

        getJson(
            route('api.v2.applications.forms.enquiry.commercial-entities', [
                'application' => $this->application->guid,
            ])
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json())
                    ->toHaveCount(5);
            });
    });

    it('does not include duplicate entities which are also business SPVs on the role tree when a commercial application', function () {
        Feature::for($this->actor)->activate(CommercialSoleTrader::class);

        $this->application->forceFill([
            'type' => ApplicationType::commercialLending(),
        ])->save();

        actingAs($this->actor);

        AddApplicationPart::make($this->application)
            ->add($this->secondary)
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();
            
        AddApplicationPart::make($this->application)
            ->add(Person::factory()->soleTrader()->withPrimaryBusinessAddress()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $this->application->people()->saveMany([
            Person::factory()->create(),
            Person::factory()->create(),
        ]);

        getJson(
            route('api.v2.applications.forms.enquiry.commercial-entities', [
                'application' => $this->application->guid,
            ])
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(PrimaryBorrowerData::class)
                    ->and($response->json())
                    ->toHaveCount(4);
            });
    });
});
