<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Data\Addresses;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\deleteJson;
use function PHPUnit\Framework\assertCount;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2023-08-02');

    $this->actor = $this->resolveActor('admin');

    $this->application = Application::create();

    $this->person = $this->application->people()->save(
        Person::factory()->withPaygIncome()->create()
    );

    $this->occupancy = $this->person->occupancies()->save(
        Occupancy::factory()->withAddress()->withInvestmentPropertyFinancials()->create()
    );

    $this->address = $this->occupancy->address;
});

describe('the update address for application form endpoint', function () {
    it('authenticates the endpoint', function () {
        deleteJson(route('api.v2.applications.forms.people.addresses.destroy', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
            'occupancy' => $this->occupancy->id,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        deleteJson(route('api.v2.applications.forms.people.addresses.destroy', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
            'occupancy' => $this->occupancy->id,
        ]), [], $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();
    });

    it('deletes an address by yeeting the occupancy', function () {
        deleteJson(route('api.v2.applications.forms.people.addresses.destroy', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
            'occupancy' => $this->occupancy->id,
        ]), [], $this->authenticateAsActor())
            ->assertNoContent();

        assertDatabaseCount(Occupancy::class, 0);
        assertDatabaseHas(Address::class, ['id' => $this->address->id]);
        assertCount(1, $this->address->refresh()->assets);
        assertCount(1, $this->address->assets->first()->expenses);
        assertCount(1, $this->address->assets->first()->liabilities);
    });

    it('removes accommodation expenses when deleting the occupancy', function () {
        Expense::query()->delete();

        $this->person->occupancies()->save(
            $occupancy = Occupancy::factory()->withAddress()->create()
        );

        $expense = Expense::factory()->for($this->application)->renterAgent()->create();
        $occupancy->address->application()->associate($this->application)->save();
        $occupancy->address->expenses()->save($expense);
        $this->person->expenses()->save($expense);

        deleteJson(route('api.v2.applications.forms.people.addresses.destroy', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
            'occupancy' => $occupancy->id,
        ]), [], $this->authenticateAsActor())
            ->assertNoContent();

        assertDatabaseCount(Expense::class, 0);
    });

    it('deletes an occupancy without an address', function () {
        $this->person->occupancies()->save(
            $occupancy = Occupancy::factory()->create()
        );

        deleteJson(route('api.v2.applications.forms.people.addresses.destroy', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
            'occupancy' => $occupancy->id,
        ]), [], $this->authenticateAsActor())
            ->assertNoContent();

        assertDatabaseCount(Occupancy::class, 1);
    });
});
