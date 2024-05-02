<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Responses\PersonData;
use App\ApplicationForms\Enquiry\Controllers\GetPeopleController;
use App\Models\Application\Application;
use App\Models\Application\Person;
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
            uri: route('api.v2.applications.forms.enquiry.people', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('returns available people who are not key contacts', function () {
        $this->application->people()->saveMany(
            Person::factory()->createMany(2)
        );

        $this->application->people()->saveMany(
            Person::factory()->keyContact()->createMany(4)
        );

        getJson(
            uri: route('api.v2.applications.forms.enquiry.people', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructureInCollection(PersonData::class)
                    ->and($response->json())
                    ->toHaveCount(2);
            });
    });
});
