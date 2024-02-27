<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers\Addresses;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->occupancies()->save(
        Occupancy::factory()->withInvestmentPropertyFinancials()->create()
    );
});

describe('the get address endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.people.address', [
            'application' => $this->application->guid,
            'occupancy' => $this->application->occupancies->first()->id,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.people.address', [
                'application' => $this->application->guid,
                'occupancy' => $this->application->occupancies->first()->id,
            ]),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('handles missing address', function () {
        getJson(
            route('api.v2.applications.forms.people.address', [
                'application' => $this->application->guid,
                'occupancy' => 'bleh',
            ]),
            $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('returns json in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.people.address', [
                'application' => $this->application->guid,
                'occupancy' => $this->application->occupancies->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('id'))->toBe($this->application->occupancies->first()->id);
                expect($response->json('applicationGuid'))->toBe($this->application->guid);
                expect($response)->toHaveDataStructure(OccupancyData::class);
            });
    });
});
