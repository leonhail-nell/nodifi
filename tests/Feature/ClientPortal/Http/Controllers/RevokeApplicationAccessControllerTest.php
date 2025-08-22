<?php

declare(strict_types=1);

use App\ClientPortal\Http\Controllers\RevokeApplicationAccessController;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\User;
use Laravel\Passport\Passport;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(RevokeApplicationAccessController::class, function () {
    beforeEach(function () {
        Feature::define(ClientPortal::class, true);

        $this->application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Test',
            'last_name' => 'Person',
            'email' => 'person@example.com',
        ]);

        $this->user = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($this->user, ['person_id' => $this->person->id]);
    });

    it('authorises the endpoint', function () {
        postJson(route('api.v2.applications.enablement.client-portal.revoke', [
            'application' => $this->application->guid,
        ]), [
            'person' => $this->person->id,
        ])->assertUnauthorized();
    });

    it('prevents access when user cannot access the application', function () {
        $unauthorizedUser = User::factory()->active()->create();

        Passport::actingAs($unauthorizedUser);

        postJson(route('api.v2.applications.enablement.client-portal.revoke', [
            'application' => $this->application->guid,
        ]), [
            'person' => $this->person->id,
        ])->assertForbidden();
    });

    it('prevents access when ClientPortal feature is inactive', function () {
        Feature::define(ClientPortal::class, false);

        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.revoke', [
            'application' => $this->application->guid,
        ]), [
            'person' => $this->person->id,
        ])->assertForbidden();
    });

    it('successfully revokes access for a person who has access to the application', function () {
        Passport::actingAs($this->actor);

        expect($this->application->users()->where('person_id', $this->person->id)->exists())->toBeTrue();

        postJson(route('api.v2.applications.enablement.client-portal.revoke', [
            'application' => $this->application->guid,
        ]), [
            'person' => $this->person->id,
        ])->assertNoContent();

        expect($this->application->refresh()->users()->where('person_id', $this->person->id)->exists())
            ->toBeFalse();
    });

    it('does not affect other users when revoking access', function () {
        $anotherPerson = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Another',
            'last_name' => 'Person',
            'email' => 'another@example.com',
        ]);

        $anotherUser = User::factory()->customer()->active()->create([
            'email' => $anotherPerson->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($anotherUser, ['person_id' => $anotherPerson->id]);

        Passport::actingAs($this->actor);

        expect($this->application->users()->count())->toBe(2);

        postJson(route('api.v2.applications.enablement.client-portal.revoke', [
            'application' => $this->application->guid,
        ]), [
            'person' => $this->person->id,
        ])->assertNoContent();

        expect($this->application->refresh()->users()->count())
            ->toBe(1)
            ->and($this->application->users()->where('person_id', $anotherPerson->id)->exists())
            ->toBeTrue();
    });

    it('ensures the person exists against the application with a linked user', function () {
        $application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $application->users()->sync([]);

        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.revoke', [
            'application' => $this->application->guid,
        ]), [
            'person' => $application->people()->first()->id,
        ])->assertUnprocessable();
    });

    it('validates that person is required', function () {
        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.revoke', [
            'application' => $this->application->guid,
        ]))->assertUnprocessable();
    });

    it('validates that person must exist', function () {
        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.client-portal.revoke', [
            'application' => $this->application->guid,
        ]), [
            'person' => 99999,
        ])->assertUnprocessable();
    });
});
