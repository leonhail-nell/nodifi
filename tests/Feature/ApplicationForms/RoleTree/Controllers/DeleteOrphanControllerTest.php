<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

describe('delete orphan person', function () {
    it('deletes an orphan person', function () {
        $person = Person::factory()->for($this->application)->create();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.orphans.destroy', [
                'application' => $this->application->guid,
                'id' => $person->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNoContent();

        expect(Person::find($person->id))->toBeNull();
    });

    it('returns 422 when person is not an orphan', function () {
        $person = Person::factory()->for($this->application)->director()->create();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.orphans.destroy', [
                'application' => $this->application->guid,
                'id' => $person->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable();
    });

    it('returns 404 when person does not belong to application', function () {
        $otherApplication = Application::factory()->create();
        $person = Person::factory()->for($otherApplication)->create();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.orphans.destroy', [
                'application' => $this->application->guid,
                'id' => $person->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNotFound();
    });
});

describe('delete orphan business', function () {
    it('deletes an orphan business', function () {
        $business = Business::factory()->for($this->application)->create();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.orphans.destroy', [
                'application' => $this->application->guid,
                'id' => $business->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNoContent();

        expect(Business::find($business->id))->toBeNull();
    });

    it('returns 422 when business is not an orphan', function () {
        $business = Business::factory()->for($this->application)->primaryCompanyBusiness()->create();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.orphans.destroy', [
                'application' => $this->application->guid,
                'id' => $business->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable();
    });

    it('returns 404 when business does not belong to application', function () {
        $otherApplication = Application::factory()->create();
        $business = Business::factory()->for($otherApplication)->create();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.orphans.destroy', [
                'application' => $this->application->guid,
                'id' => $business->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNotFound();
    });
});

it('returns 404 for non-existent entity', function () {
    deleteJson(
        uri: route('api.v2.applications.forms.role-tree.orphans.destroy', [
            'application' => $this->application->guid,
            'id' => '999999999',
        ]),
        headers: $this->authenticateAsActor()
    )
        ->assertNotFound();
});
