<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\PrivacyDisclosures;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\User;
use Laravel\Passport\Passport;
use Symfony\Component\HttpFoundation\Response;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('DocumentGeneration', 'DocumentGeneration-PrivacyDisclosure');

beforeEach(fn () => config('salesforce.api_disabled') && test()->markTestSkipped('Salesforce API is disabled.'));

it('shows the current privacy disclosure for a person', function () {
    $this->travelTo('2023-11-22 16:40:00');

    $user = User::factory()->create(['username' => 'PLAN.070543']);

    /** @var \App\Models\Application\Person */
    $person = Person::factory()->for(Application::factory(['owner_user_id' => $user->id]))->create();

    $person->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
    );

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('applications.valid-credit-license', [
            $person->application,
        ]))
        ->assertOk();
});

it('handles error if insufficient details', function () {
    $this->travelTo('2023-11-22 16:40:00');

    /** @var \App\Models\Application\Person */
    $person = Person::factory()->for(Application::factory())->create();

    $person->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
    );

    Passport::actingAs($this->resolveActor('admin'));
    $this
        ->getJson(route('applications.valid-credit-license', [
            $person->application,
        ]))
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('handles type error with incomplete SF data', function () {
    $user = User::factory()->create(['username' => 'LMAF.069697']);

    /** @var \App\Models\Application\Person */
    $person = Person::factory()->for(Application::factory(['owner_user_id' => $user->id]))->create();

    $person->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
    );

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('applications.valid-credit-license', [
            $person->application,
        ]))
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});
