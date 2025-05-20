<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns unique addresses regardless of occupancy', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);

    $application = Application::factory()->withPeople()->create([
        'owner_user_id' => $actor->id,
    ]);

    $returnMeOnce = Address::factory()
        ->for($application)
        ->has(Occupancy::factory()
            ->for($application)
            ->times(2)
        )
        ->create();

    Address::factory()
        ->has(Occupancy::factory()
            ->for($application)
            ->times(2)
        )
        ->create();

    getJson(route('api.v2.applications.forms.people.copyable-addresses', [
        'application' => $application->guid,
        'person' => $application->people->first()->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($returnMeOnce) {
            expect(collect($response->json())->pluck('address.id')->toArray())->toBe([
                $returnMeOnce->id,
            ]);
        });
});

it('handles addresses with no occupancy associated to it', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);

    $application = Application::factory()->withPeople()->create([
        'owner_user_id' => $actor->id,
    ]);

    Address::factory()
        ->for($application)
        ->has(Occupancy::factory()
            ->for($application)
        )
        ->create();

    Address::factory()
        ->for($application)
        ->create();

    getJson(route('api.v2.applications.forms.people.copyable-addresses', [
        'application' => $application->guid,
        'person' => $application->people->first()->id,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json())
                ->toHaveCount(1);
        });
});

it('excludes addresses that are already occupied by the person', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);

    $application = Application::factory()->withPeople()->create([
        'owner_user_id' => $actor->id,
    ]);

    Address::factory()
        ->for($application)
        ->has(Occupancy::factory()
            ->for($application)
            ->for($application->people->first())
        )
        ->create();

    Address::factory()
        ->for($application)
        ->has(Occupancy::factory()
            ->for($application)
        )
        ->create();

    Address::factory()
        ->for($application)
        ->has(Occupancy::factory()
            ->for($application)
        )
        ->create();

    getJson(route('api.v2.applications.forms.people.copyable-addresses', [
        'application' => $application->guid,
        'person' => $application->people->first()->id,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json())
                ->toHaveCount(2);
        });
});
