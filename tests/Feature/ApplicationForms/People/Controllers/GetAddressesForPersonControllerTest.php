<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers\People;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Application Forms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    Occupancy::factory()->times(3)->create();

    $this->application = Application::factory()->commercialPartnership()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $occupancies = Occupancy::factory()->times(3)->withInvestmentPropertyFinancials()->create();
    $this->application->people->first()->occupancies()->saveMany($occupancies);
    $this->application->occupancies()->saveMany($occupancies);
});

describe('the get addresses for person controller endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.people.person.addresses', [
            'application' => $this->application->guid,
            'person' => $this->application->people->first()->id,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.people.person.addresses', [
                'application' => $this->application->guid,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('handles missing person', function () {
        getJson(
            route('api.v2.applications.forms.people.person.addresses', [
                'application' => $this->application->guid,
                'person' => 'bleh',
            ]),
            $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('returns people data in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.people.person.addresses', [
                'application' => $this->application->guid,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json())->toHaveCount(3);
                expect($response)->toHaveDataStructureInCollection(OccupancyData::class);
            });
    });
});
