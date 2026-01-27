<?php

declare(strict_types=1);

use App\ClientPortal\Http\Controllers\GetClientPortalPeopleController;
use App\ClientPortal\Notifications\ClientPortalWelcomeNotification;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\PlatformDomain;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\PartTree\PartTree;
use App\PasswordReset;
use App\User;
use Laravel\Passport\Passport;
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

    it('returns empty collection when no people on application', function () {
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
        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->assertJsonStructure([
                [
                    'id',
                    'name',
                    'email',
                    'clientPortalAccessSent',
                    'factFindEnabled',
                    'accountSetupUrl',
                    'hasSetupAccount',
                    'isTokenExpired',
                ],
            ]);
    });

    it('returns people sorted by name', function () {
        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))
            ->assertOk();

        expect($this->application->peopleOnPartTree()->sortBy('name')->pluck('id')->toArray())
            ->toBe(collect($response->json())->pluck('id')->toArray());
    });

    it('correctly indicates when client portal access has been sent', function () {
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

    it('returns false for account setup properties when client portal access not sent', function () {
        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        // When no invite sent, account setup properties should be false (except isTokenExpired defaults to true)
        expect($response->json())
            ->{0}->clientPortalAccessSent->toBeFalse()
            ->{0}->hasSetupAccount->toBeFalse()
            ->{0}->isTokenExpired->toBeTrue();
    });

    it('returns account setup URL when invite sent and account not setup with valid token', function () {
        $person = $this->application->people()->first();

        PlatformDomain::factory()->create([
            'group_id' => $this->actor->default_group_id,
            'platform_id' => Platform::CustomerPortal->id(),
            'domain' => 'some.domain.com',
        ]);

        // Create user without password (account not setup) and attach to application
        $user = User::factory()->active()->create([
            'email' => $person->email,
            'password' => null,
        ]);

        $this->application->users()->attach($user, ['person_id' => $person->id]);

        // Create password reset token (not expired - just created)
        PasswordReset::forceCreate([
            'email' => $user->email,
            'token' => 'test-token-hash',
            'created_at' => now(),
        ]);

        // Send notification which stores the URL
        $person->notify(new ClientPortalWelcomeNotification(
            $this->actor,
            $person,
            'test-token'
        ));

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($response->json())
            ->{0}->clientPortalAccessSent->toBeTrue()
            ->{0}->hasSetupAccount->toBeFalse()
            ->{0}->isTokenExpired->toBeFalse()
            ->{0}->accountSetupUrl->toContain('account-setup');
    });

    it('returns null account setup URL when account already setup', function () {
        $person = $this->application->people()->first();

        PlatformDomain::factory()->create([
            'group_id' => $this->actor->default_group_id,
            'platform_id' => Platform::CustomerPortal->id(),
            'domain' => 'some.domain.com',
        ]);

        // Create user with password (account already setup) and attach to application
        $user = User::factory()->active()->create([
            'email' => $person->email,
            'password' => bcrypt('password'),
        ]);

        $this->application->users()->attach($user, ['person_id' => $person->id]);

        // Create password reset token
        PasswordReset::forceCreate([
            'email' => $user->email,
            'token' => 'test-token-hash',
            'created_at' => now(),
        ]);

        // Send notification
        $person->notify(new ClientPortalWelcomeNotification(
            $this->actor,
            $person,
            'test-token'
        ));

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($response->json())
            ->{0}->clientPortalAccessSent->toBeTrue()
            ->{0}->hasSetupAccount->toBeTrue()
            ->{0}->isTokenExpired->toBeFalse()
            ->{0}->accountSetupUrl->toBe('');
    });

    it('marks token as expired when password reset is older than 60 minutes', function () {
        $person = $this->application->people()->first();

        PlatformDomain::factory()->create([
            'group_id' => $this->actor->default_group_id,
            'platform_id' => Platform::CustomerPortal->id(),
            'domain' => 'some.domain.com',
        ]);

        // Create user without password (account not setup) and attach to application
        $user = User::factory()->active()->create([
            'email' => $person->email,
            'password' => null,
        ]);

        $this->application->users()->attach($user, ['person_id' => $person->id]);

        // Create expired password reset token (61 minutes ago)
        PasswordReset::forceCreate([
            'email' => $user->email,
            'token' => 'test-token-hash',
            'created_at' => now()->subMinutes(61),
        ]);

        // Send notification
        $person->notify(new ClientPortalWelcomeNotification(
            $this->actor,
            $person,
            'test-token'
        ));

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        expect($response->json())
            ->{0}->clientPortalAccessSent->toBeTrue()
            ->{0}->hasSetupAccount->toBeFalse()
            ->{0}->isTokenExpired->toBeTrue()
            ->{0}->accountSetupUrl->toBe('');
    });

    it('marks token as expired when no password reset record exists', function () {
        $person = $this->application->people()->first();

        PlatformDomain::factory()->create([
            'group_id' => $this->actor->default_group_id,
            'platform_id' => Platform::CustomerPortal->id(),
            'domain' => 'some.domain.com',
        ]);

        // Create user without password and attach to application
        $user = User::factory()->active()->create([
            'email' => $person->email,
            'password' => null,
        ]);

        $this->application->users()->attach($user, ['person_id' => $person->id]);

        // No password reset token created - simulates edge case

        // Send notification
        $person->notify(new ClientPortalWelcomeNotification(
            $this->actor,
            $person,
            'test-token'
        ));

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.people', [
            'application' => $this->application->guid,
        ]))->assertOk();

        // Token should be marked as expired when no password_reset record exists
        expect($response->json())
            ->{0}->clientPortalAccessSent->toBeTrue()
            ->{0}->hasSetupAccount->toBeFalse()
            ->{0}->isTokenExpired->toBeTrue()
            ->{0}->accountSetupUrl->toBe('');
    });
});
