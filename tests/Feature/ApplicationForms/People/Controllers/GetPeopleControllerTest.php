<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers\Applications;

use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->people()->save(
        Person::factory()->withPaygIncome()->create()
    );
});

describe('get people controller endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.people.index', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.people.index', $this->application->guid),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('handles missing application', function () {
        getJson(
            route('api.v2.applications.forms.people.index', 'bleh'),
            $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('returns people data in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.people.index', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json()[0]['id'])->toBe($this->application->people->first()->id);
                expect($response->json()[0]['applicationGuid'])->toBe($this->application->guid);
                expect($response)->toHaveDataStructureInCollection(PersonData::class);
            });
    });
});
