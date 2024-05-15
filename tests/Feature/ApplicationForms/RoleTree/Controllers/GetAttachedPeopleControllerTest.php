<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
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

it('authorizes the endpoint', function () {
    $this->application
        ->owner()
        ->associate($this->resolveActor('admin'))
        ->save();

    getJson(
        uri: route('api.v2.applications.forms.role-tree.people.attached', [
            'application' => $this->application->guid,
        ]),
        headers: $this->authenticateAsActor()
    )
        ->assertForbidden();
});

it('returns attached people', function () {
    $this->application->people()->saveMany(
        Person::factory()->createMany(2)
    );

    $this->application->people()->saveMany(
        Person::factory()->createMany(4)
    );

    AddApplicationPart::make($this->application)
        ->add($person = Person::factory()->withCurrentOccupancy()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    getJson(
        uri: route('api.v2.applications.forms.role-tree.people.attached', [
            'application' => $this->application->guid,
        ]),
        headers: $this->authenticateAsActor()
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person) {
            expect($response->json())
                ->toHaveCount(1)
                ->{0}->id->toBe($person->id);

            expect($response)
                ->toHaveDataStructureInCollection(PersonData::class);
        });
});
