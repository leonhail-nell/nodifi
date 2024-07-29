<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers\People;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    Occupancy::factory()->times(3)->create();

    $this->application = Application::factory()->commercialPartnership()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $occupancies = Occupancy::factory()->times(3)->withInvestmentPropertyFinancials()->create();

    // The financial objects need to be attached to the occupancy, address,
    // person, and application.
    $this->application->people->first()->occupancies()->saveMany($occupancies);
    $this->application->people->first()->assets()->saveMany(Asset::all());
    $this->application->people->first()->expenses()->saveMany(Expense::all());
    $this->application->people->first()->liabilities()->saveMany($liabilities = Liability::all());
    $this->application->liabilities()->saveMany($liabilities);
    $this->application->occupancies()->saveMany($occupancies);
});

describe('the get addresses for person controller endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.people.addresses.index', [
            'application' => $this->application->guid,
            'person' => $this->application->people->first()->id,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.people.addresses.index', [
                'application' => $this->application->guid,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('handles missing person', function () {
        getJson(
            route('api.v2.applications.forms.people.addresses.index', [
                'application' => $this->application->guid,
                'person' => 'bleh',
            ]),
            $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('returns people data in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.people.addresses.index', [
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

    it('sorts addresses by start date descending', function () {
        $person = $this->application->people->first();

        $person->occupancies()->delete();

        $person->occupancies()->saveMany([
            Occupancy::factory()->create([
                'start_date' => Date::parse('2020-01-01'),
            ]),
            Occupancy::factory()->create([
                'start_date' => Date::parse('2020-01-02'),
            ]),
        ]);

        getJson(
            route('api.v2.applications.forms.people.addresses.index', [
                'application' => $this->application->guid,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->assertJson([
                [
                    'startDate' => '2020-01-02',
                ],
                [
                    'startDate' => '2020-01-01',
                ],
            ]);
    });
});
