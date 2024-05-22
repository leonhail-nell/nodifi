<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns people related to the application that are not the current person', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    $currentPerson = Person::factory()
        ->withCurrentOccupancy()
        ->withPreviousOccupancy()
        ->for($application)
        ->create();

    $otherPerson = Person::factory()
        ->withCurrentOccupancy()
        ->withPreviousOccupancy()
        ->for($application)
        ->create();

    // We reject people with no address history.
    Person::factory()
        ->for($application)
        ->create();

    getJson(route('api.v2.applications.forms.people.copyable-address-histories', [
        'application' => $application->guid,
        'person' => $currentPerson->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($otherPerson) {
            expect(collect($response->json())->pluck('id')->toArray())->toBe([
                $otherPerson->id,
            ]);
        });
});
