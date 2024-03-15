<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers\People;

use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Application Forms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->people()->save(
        $this->keyContact = Person::factory()->withCurrentOccupancy()->keyContact()->create()
    );
});

describe('get key contact controller endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.key-contacts.show', [
                'application' => $this->application,
                'person' => $this->keyContact->id,
            ])
        )
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.key-contacts.show', [
                'application' => $this->application,
                'person' => $this->keyContact->id,
            ]),
            $this->authenticateAs($this->resolveActor('user_manager'))
        )
            ->assertForbidden();
    });

    it('handles missing person', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.key-contacts.show', [
                'application' => $this->application,
                'person' => 'sneaky',
            ]),
            $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('returns key contact data in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.key-contacts.show', [
                'application' => $this->application,
                'person' => $this->keyContact->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->id->toBe($this->keyContact->id);
            });
    });
});
