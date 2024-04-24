<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\RoleTree\Controllers\GetAttachedBusinessesController;
use App\Models\Application\Application;
use App\Models\Application\Business;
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

describe(GetAttachedBusinessesController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.role-tree.businesses.attached', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('returns attached businesses', function () {
        $this->application->businesses()->saveMany(
            Business::factory()->trust()->createMany(2)
        );

        $this->application->businesses()->saveMany(
            Business::factory()->primaryCompanyBusiness()->createMany(4)
        );

        AddApplicationPart::make($this->application)
            ->add($business = Business::factory()->primaryCompanyBusiness()->withAddress()->create())
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.role-tree.businesses.attached', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($business) {
                expect($response->json())
                    ->toHaveCount(1)
                    ->{0}->id->toBe($business->id);

                expect($response)
                    ->toHaveDataStructureInCollection(BusinessData::class);
            });
    });
});
