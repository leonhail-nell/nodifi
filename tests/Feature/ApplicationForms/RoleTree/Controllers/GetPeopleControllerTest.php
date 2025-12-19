<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Controllers\GetPeopleController;
use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\Models\Application\Application;
use App\Models\Application\Person;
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

describe(GetPeopleController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.role-tree.people', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('returns available people', function () {
        $this->application->people()->saveMany(
            Person::factory()->createMany(2)
        );

        $this->application->people()->saveMany(
            Person::factory()->director()->createMany(4)
        );

        getJson(
            uri: route('api.v2.applications.forms.role-tree.people', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->toHaveCount(6);

                expect($response)
                    ->toHaveDataStructureInCollection(PersonEntityData::class);
            });
    });

    it('excludes people that create cyclic dependencies', function () {
        $part = AddApplicationPart::make($this->application)
            ->add(Person::factory()->create())
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.role-tree.people', [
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

    it('excludes root level people when flag is set', function () {
        // Create root-level people (children of the loan)
        $rootPerson = Person::factory()->create();
        AddApplicationPart::make($this->application)
            ->add($rootPerson)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        // Create non-root people
        $nonRootPeople = Person::factory()->createMany(3);
        $this->application->people()->saveMany($nonRootPeople);

        getJson(
            uri: route('api.v2.applications.forms.role-tree.people', [
                'excludeRootPeople' => true,
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())->toHaveCount(3);

                expect($response)
                    ->toHaveDataStructureInCollection(PersonEntityData::class);
            });
    });
});
