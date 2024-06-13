<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\SMS\Controllers\GetAvailableRecipientsController;
use App\SMS\Data\Responses\RecipientData;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->people()->saveMany([
        $this->firstPerson = Person::factory()->create(),
        Person::factory()->create(),
    ]);
});

describe(GetAvailableRecipientsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.sms.available-recipients', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.sms.available-recipients', $this->application->guid),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('returns json in the correct format', function () {
        getJson(
            route('api.v2.applications.sms.available-recipients', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(RecipientData::class)
                    ->and($response->json())
                    ->toHaveCount(2)
                    ->and($response->json()[0])
                    ->id->toBe($this->firstPerson->id)
                    ->name->toBe($this->firstPerson->name)
                    ->mobilePhone->toBe($this->firstPerson->mobile_phone);
            });
    });

    it('ignores people associated without mobile numbers against them', function () {
        $this->firstPerson->update([
            'mobile_phone' => null,
        ]);

        getJson(
            route('api.v2.applications.sms.available-recipients', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(RecipientData::class)
                    ->and($response->json())
                    ->toHaveCount(1)
                    ->and($response->json()[0])
                    ->id->not->toBe($this->firstPerson->id)
                    ->name->not->toBe($this->firstPerson->name)
                    ->mobilePhone->not->toBeNull();
            });
    });
});
