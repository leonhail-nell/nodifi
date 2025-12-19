<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Controllers\GetBusinessesController;
use App\ApplicationForms\RoleTree\Data\Responses\BusinessEntityData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

describe(GetBusinessesController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.role-tree.businesses', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('returns available businesses', function () {
        $this->application->businesses()->saveMany(
            Business::factory()->trust()->createMany(2)
        );

        $this->application->businesses()->saveMany(
            Business::factory()->primaryCompanyBusiness()->createMany(4)
        );

        getJson(
            uri: route('api.v2.applications.forms.role-tree.businesses', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->toHaveCount(6);

                expect($response)
                    ->toHaveDataStructureInCollection(BusinessEntityData::class);
            });
    });

    it('excludes businesses that create cyclic dependencies', function () {
        $part = AddApplicationPart::make($this->application)
            ->add(Business::factory()->primaryCompanyBusiness()->create())
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.role-tree.businesses', [
                'parentPartId' => $part->id,
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())->toHaveCount(0);
            });
    });

    it('returns available businesses attached to a loan', function () {
        $part = AddApplicationPart::make($this->application)
            ->add(Business::factory()->primaryCompanyBusiness()->create())
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $this->application->businesses()->saveMany(
            Business::factory()->trust()->createMany(2)
        );

        getJson(
            uri: route('api.v2.applications.forms.role-tree.businesses', [
                'parentPartId' => $part->id,
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())->toHaveCount(2);
            });
    });

    it('does not return businesses with no kindId', function () {
        $part = AddApplicationPart::make($this->application)
            ->add(Business::factory()->primaryCompanyBusiness()->create())
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $this->application->businesses()->save(
            Business::factory()->make([
                'kind_id' => null,
            ])
        );

        $this->application->businesses()->save(
            Business::factory()->trust()->make()
        );

        getJson(
            uri: route('api.v2.applications.forms.role-tree.businesses', [
                'parentPartId' => $part->id,
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())->toHaveCount(1);
            });
    });

    it('allows a flag to remove any root businesses from the results', function () {
        $this->application->businesses()->saveMany(
            Business::factory()->trust()->createMany(2)
        );

        AddApplicationPart::make($this->application)
            ->add(Business::factory()
                ->withAddress()
                ->create()
            )
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()
                ->withAddress()
                ->create()
            )
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()
                ->withAddress()
                ->create()
            )
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.role-tree.businesses', [
                'excludeRootBusinesses' => true,
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())->toHaveCount(2);
            });
    });
});
