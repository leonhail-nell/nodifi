<?php

declare(strict_types=1);

use App\ClientPortal\Data\Responses\ClientPortalPeopleData;
use App\ClientPortal\Http\Controllers\GetClientPortalPeopleController;
use App\ClientPortal\Notifications\ClientPortalWelcomeNotification;
use App\Enums\Platform;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\Models\Application\PlatformDomain;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\PartTree\PartTree;
use App\User;
use Laravel\Passport\Passport;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetClientPortalPeopleController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->consumerJoint()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);
    });

    it('authorises the endpoint', function () {
        getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access when user cannot access the application', function () {
        $unauthorizedUser = User::factory()->active()->create();

        Passport::actingAs($unauthorizedUser);

        getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('prevents access when ClientPortal feature is inactive', function () {
        Feature::define(ClientPortal::class, false);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('returns empty collection when no people on application', function () {
        Feature::define(ClientPortal::class, true);

        $emptyApplication = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $emptyApplication->guid,
        ]))->assertOk();

        expect($response->json())->toBeArray()->toHaveCount(0);
    });

    it('returns people on application with correct data structure', function () {
        Feature::define(ClientPortal::class, true);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->assertJsonStructure([
                ClientPortalPeopleData::structure(),
            ]);
    });

    it('returns people sorted by name', function () {
        Feature::define(ClientPortal::class, true);

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))
            ->assertOk();

        expect($this->application->peopleOnPartTree()->sortBy('name')->pluck('id')->toArray())
            ->toBe(collect($response->json())->pluck('id')->toArray());
    });

    it('correctly indicates when client portal access has been sent', function () {
        Feature::define(ClientPortal::class, true);

        PlatformDomain::factory()->create([
            'group_id' => $this->actor->default_group_id,
            'platform_id' => Platform::CustomerPortal->id(),
            'domain' => 'some.domain.com',
        ]);

        $this->application->people()->first()->notify(new ClientPortalWelcomeNotification(
            $this->actor,
            $this->application->people()->first(),
            'test-token'
        ));

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($response->json())
            ->{0}->clientPortalAccessSent->toBeTrue()
            ->{1}->clientPortalAccessSent->toBeFalse();
    });

    it('correctly indicates fact find enabled status', function () {
        Feature::define(ClientPortal::class, true);

        $user = User::factory()->active()->create([
            'email' => $this->application->people()->first()->email,
        ]);

        $this->application->users()->attach($user, [
            'person_id' => $this->application->people()->first()->id,
        ]);

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($response->json())
            ->{0}->factFindEnabled->toBeTrue()
            ->{1}->factFindEnabled->toBeFalse();
    });

    it('handles people with empty emails and names correctly', function () {
        Feature::define(ClientPortal::class, true);

        Passport::actingAs($this->actor);

        $this->application->people()->skip(1)->first()->update([
            'email' => '',
        ]);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($response->json())
            ->{1}->email->toBe('');
    });

    it('does not show orphaned people on the application if not already invited', function () {
        Feature::define(ClientPortal::class, true);

        $otherPerson = $this->application->people()->forceCreate([
            'first_name' => 'Other',
            'last_name' => 'Person',
            'email' => 'other@example.com',
        ]);

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($otherPerson->id)
            ->not->toBeIn(collect($response->json())->pluck('id')->toArray());
    });

    it('shows an orphaned person on the application if already invited', function () {
        Feature::define(ClientPortal::class, true);

        $otherPerson = $this->application->people()->forceCreate([
            'first_name' => 'Other',
            'last_name' => 'Person',
            'email' => 'other@example.com',
        ]);

        $user = User::factory()->active()->create([
            'email' => $otherPerson->email,
        ]);

        $this->application->users()->attach($user, [
            'person_id' => $otherPerson->id,
        ]);

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($otherPerson->id)
            ->toBeIn(collect($response->json())->pluck('id')->toArray());
    });

    it('does not return duplicate users if already invited and have a role on the application', function () {
        Feature::define(ClientPortal::class, true);

        $otherPerson = $this->application->people()->forceCreate([
            'first_name' => 'Other',
            'last_name' => 'Person',
            'email' => 'other@example.com',
        ]);

        $user = User::factory()->active()->create([
            'email' => $otherPerson->email,
        ]);

        $this->application->users()->attach($user, [
            'person_id' => $otherPerson->id,
        ]);

        PartTree::make($this->application)
            ->add($otherPerson)
            ->to($this->application->loan)
            ->as(Kinds\Part::applicant())
            ->save();

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($response->json())
            ->toHaveCount(3)
            ->and(collect($response->json())->pluck('id')->filter(fn ($personId) => $personId === $otherPerson->id))
            ->toHaveCount(1);
    });
});
