<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Controllers\CopyAddressController;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->application->people()->save(
        $this->person = Person::factory()->make()
    );
});

describe(CopyAddressController::class, function () {
    it('authorises the endpoint', function () {
        $this->application->forceFill([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);

        $this->application->occupancies()->save(
            $address = Occupancy::factory()->withInvestmentPropertyFinancials()->make()
        );

        $this->application->save();

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'addressId' => $address->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('copies an address', function () {
        $this->application->occupancies()->save(
            $address = Occupancy::factory()->withInvestmentPropertyFinancials()->make()
        );

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'addressId' => $address->id,
                'type' => OccupancySituation::previous()->value,
                'situation' => ResidentialSituation::renterAgent()->value,
                'startDate' => '2019-01-02',
                'endDate' => '2020-01-02',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->person->occupancies)
            ->toHaveCount(1);

        expect($this->person->occupancies->first())
            ->address->not->toBeNull()
            ->address->id->toBe($address->address->id)
            ->occupancy_situation->toBe(OccupancySituation::previous()->value)
            ->residential_situation->toBe(ResidentialSituation::renterAgent()->value)
            ->start_date->timestamp->toBe(Date::parse('2019-01-02')->timestamp)
            ->end_date->timestamp->toBe(Date::parse('2020-01-02')->timestamp);
    });

    it('forbids copying an address from another application', function () {
        $address = Occupancy::factory()
            ->withApplication()
            ->withInvestmentPropertyFinancials()
            ->create();

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'addressId' => $address->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable();

        expect($this->person->occupancies)
            ->toHaveCount(0);
    });

    it('forbids copying an address with no address record', function () {
        $this->application->occupancies()->save(
            $address = Occupancy::factory()->make()
        );

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'addressId' => $address->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable();

        expect($this->person->occupancies)
            ->toHaveCount(0);
    });

    it('forbids copying an address with no application record', function () {
        $address = Occupancy::factory()->create();

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'addressId' => $address->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable();

        expect($this->person->occupancies)
            ->toHaveCount(0);
    });

    it('validates the payload', function () {
        $this->application->occupancies()->save(
            $address = Occupancy::factory()->withInvestmentPropertyFinancials()->make()
        );

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'addressId' => $address->id,
                'type' => 'oh no',
                'situation' => 'im homeless',
                'startDate' => '01-01-2019 not a date',
                'endDate' => 'N\A',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'type',
                'situation',
                'startDate',
                'endDate'
            );

        expect($this->person->occupancies)
            ->toHaveCount(0);
    });
});
