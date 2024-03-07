<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->people()->saveMany(
        Person::factory()->withCurrentOccupancy()->keyContact()->createMany(3)
    );
});

describe('the get key contact delete endpoint', function () {
    it('authenticates the endpoint', function () {
        deleteJson(route('api.v2.applications.forms.enquiry.key-contacts.destroy', [
            'application' => $this->application->guid,
            'person' => $this->application->people->first()->id,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        deleteJson(
            uri: route('api.v2.applications.forms.enquiry.key-contacts.destroy', [
                'application' => $this->application->guid,
                'person' => $this->application->people->first()->id,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('returns json in the correct format', function () {
        deleteJson(
            uri: route('api.v2.applications.forms.enquiry.key-contacts.destroy', [
                'application' => $this->application->guid,
                'person' => $this->application->people->first()->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNoContent()
            ->tap(function () {
                $this->application->load('people');

                expect($this->application)
                    ->people->filter->isKeyContact()
                    ->toHaveCount(2);
            });
    });

    it('handles a person without a key contact part kind', function () {
        $this->application->people()->save(
            $this->regularJoe = Person::factory()->withCurrentOccupancy()->create()
        );

        deleteJson(
            uri: route('api.v2.applications.forms.enquiry.key-contacts.destroy', [
                'application' => $this->application->guid,
                'person' => $this->regularJoe->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNoContent()
            ->tap(function () {
                $this->application->load('people');

                expect($this->application)
                    ->people->filter->isKeyContact()
                    ->toHaveCount(3)
                    ->people
                    ->toHaveCount(4);
            });
    });
});
