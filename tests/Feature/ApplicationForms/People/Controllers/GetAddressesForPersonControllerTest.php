<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers\People;

use App\ApplicationForms\People\Data\Responses\PersonOccupancyHistoryData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use Carbon\Carbon;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Carbon::setTestNow('2025-08-05');

    $this->actor = $this->resolveActor('admin');

    Occupancy::factory()->times(3)->create();

    $this->application = Application::factory()->commercialPartnership()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    Occupancy::factory()
        ->withInvestmentPropertyFinancials()
        ->create();

    // The financial objects need to be attached to the occupancy, address,
    // person, and application.
    $this->application->people->first()->occupancies()->saveMany($occupancies = [
        Occupancy::factory()->create([
            'start_date' => Date::parse('2010-01-01'),
            'end_date' => Date::parse('2020-01-01'),
        ]),
        Occupancy::factory()->create([
            'start_date' => Date::parse('2020-01-01'),
            'end_date' => Date::parse('2020-01-02'),
        ]),
        Occupancy::factory()->create([
            'start_date' => Date::parse('2020-01-02'),
            'end_date' => Date::parse('2025-07-01'),
        ]),
    ]);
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
        test()->travelTo('2025-08-15');

        getJson(
            route('api.v2.applications.forms.people.addresses.index', [
                'application' => $this->application->guid,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(PersonOccupancyHistoryData::class)
                ->and($response->json())
                ->toHaveKeys(['totalOccupancyTime', 'addresses'])
                ->addresses->toHaveCount(3)
                ->totalOccupancyTime->toBe('15 years, 7 months')
            );
    });

    it('sorts addresses by start date descending', function () {
        test()->travelTo('2025-08-15');

        getJson(
            route('api.v2.applications.forms.people.addresses.index', [
                'application' => $this->application->guid,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->totalOccupancyTime->toBe('15 years, 7 months')
                ->addresses->toHaveCount(3)
                ->addresses->{0}->startDate->toBe('2020-01-02')
                ->addresses->{1}->startDate->toBe('2020-01-01')
                ->addresses->{2}->startDate->toBe('2010-01-01')
            );
    });
});
