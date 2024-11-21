<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Controllers\CopyAddressHistoryController;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->people()->save(
        $this->personToCopy = Person::factory()
            ->withCurrentOccupancy()
            ->withPreviousOccupancy()
            ->create()
    );

    $this->application->people()->save(
        $this->personToCopyTo = Person::factory()->create()
    );
});

describe(CopyAddressHistoryController::class, function () {
    it('authorises the endpoint', function () {
        $this->application->forceFill([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);

        $this->application->save();

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address-history', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'personId' => $this->personToCopy->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('copies address history', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.copy-address-history', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'personId' => $this->personToCopy->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->personToCopyTo->occupancies)->toHaveCount(2);

        expect($this->personToCopyTo->occupancies->first())
            ->occupancy_situation->toBe(OccupancySituation::current()->value)
            ->residential_situation->toBe(ResidentialSituation::mortgageOwnerOccupied()->value)
            ->start_date->timestamp->toBe($this->personToCopy->occupancies->first()->start_date->timestamp)
            ->end_date->toBeNull()
            ->id->not->toBe($this->personToCopy->occupancies->first()->id)
            ->address->id->toBe($this->personToCopy->occupancies->first()->address->id);

        expect($this->personToCopyTo->occupancies->last())
            ->occupancy_situation->toBe(OccupancySituation::previous()->value)
            ->residential_situation->toBe(ResidentialSituation::mortgageOwnerOccupied()->value)
            ->start_date->timestamp->toBe($this->personToCopy->occupancies->last()->start_date->timestamp)
            ->end_date->timestamp->toBe($this->personToCopy->occupancies->last()->end_date->timestamp)
            ->id->not->toBe($this->personToCopy->occupancies->last()->id)
            ->address->id->toBe($this->personToCopy->occupancies->last()->address->id);
    });

    it('validates the request', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.copy-address-history', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'personId' => '567',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'personId'
            );
    });

    it('fails if the provided person does not belong to the application', function () {
        $person = Person::factory()->withApplication()->create();

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address-history', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'personId' => $person->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'personId'
            );
    });

    it('fails if a person already has an address hostory', function () {
        $this->personToCopyTo->occupancies()->save(
            Occupancy::factory()->create()
        );

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address-history', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'personId' => $this->personToCopy->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'person'
            );
    });

    it('does not skip occupancies without an address', function () {
        $this->personToCopy->occupancies()->save(
            Occupancy::factory()->create()
        );

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address-history', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'personId' => $this->personToCopy->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->personToCopyTo->occupancies)->toHaveCount(3);
    });
});
