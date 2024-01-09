<?php

declare(strict_types=1);

use App\Models\Application\UserSetting;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
);

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can create a user setting resource', function () {
    /** @var \App\User */
    $user = User::factory()->create();
    $user->userSetting()->delete();

    $this
        ->withResourceType('user-settings')
        ->doCreate([
            'type' => 'user-settings',
            'attributes' => [
                'bid' => 0,
                'b2b' => 1,
                'assister' => 0,
                'locked-rate' => 1,
                'locked-discount' => 1,
                'can-submit-app-own' => 1,
                'can-submit-app-others' => 1,
                'can-select-app-owner-own' => 1,
                'can-select-app-owner-others' => 1,
                'attach-to-users-on-applications-created' => 1,
                'attach-to-users-on-applications-updated' => 1,
                'can-select-application' => 1,
                'can-select-quote' => 1,
                'can-select-tnf' => 1,
                'can-select-scenario' => 1,
                'can-select-app-consumer-asset' => 1,
                'can-select-app-consumer-personal' => 1,
                'can-select-app-commercial-asset' => 1,
                'can-select-app-commercial-funding' => 1,
                'can-select-app-inspector' => 1,
                'asset-broker' => 1,
            ],
            'relationships' => [
                'user' => [
                    'data' => [
                        'type' => 'users',
                        'id' => (string) $user->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonSchema('schemas/user-setting.show.json');
});

it('can update a user setting resource', function () {
    /** @var \App\User */
    $user = User::factory()->create();

    $this
        ->withResourceType('user-settings')
        ->doUpdate([
            'type' => 'user-settings',
            'id' => (string) $user->userSetting->getKey(),
            'attributes' => [
                'bid' => 0,
                'assister' => 0,
                'locked-rate' => 0,
                'locked-discount' => 0,
                'can-submit-app-own' => 0,
                'can-submit-app-others' => 0,
                'can-select-app-owner-own' => 0,
                'can-select-app-owner-others' => 0,
                'attach-to-users-on-applications-created' => 0,
                'attach-to-users-on-applications-updated' => 0,
                'can-select-application' => 0,
                'can-select-quote' => 0,
                'can-select-tnf' => 0,
                'can-select-scenario' => 0,
                'can-select-app-consumer-asset' => 0,
                'can-select-app-consumer-personal' => 0,
                'can-select-app-commercial-asset' => 0,
                'can-select-app-commercial-funding' => 0,
                'can-select-app-inspector' => 0,
                'asset-broker' => 0,
            ],
        ])
        ->assertOk()
        ->assertJsonSchema('schemas/user-setting.show.json');
});

it('can delete any user setting', function () {
    /** @var \App\Models\Application\UserSetting */
    $userSetting = UserSetting::factory()->create();

    $this
        ->withResourceType('user-settings')
        ->doDelete($userSetting->getKey())
        ->assertStatus(204);
});

it('does not allow user to update user setting with specific role', function (Closure $getUser) {
    Passport::actingAs($getUser($this));

    /** @var \App\User */
    $user = $this->resolveActor('user');

    $this
        ->withResourceType('user-settings')
        ->doUpdate([
            'type' => 'user-settings',
            'id' => (string) $user->userSetting->getKey(),
            'attributes' => [],
        ])
        ->assertStatus(Response::HTTP_FORBIDDEN);
})->with('actorWithRolesProvider');

it('does not allow user to create user setting with specific role', function (Closure $getUser) {
    Passport::actingAs($getUser($this));

    $this
        ->withResourceType('user-settings')
        ->doCreate([
            'type' => 'user-settings',
            'attributes' => [],
        ])
        ->assertStatus(Response::HTTP_FORBIDDEN);
})->with('actorWithRolesProvider');

it('does not allow user to delete user setting with specific role', function (Closure $getUser) {
    Passport::actingAs($getUser($this));

    /** @var \App\User */
    $user = $this->resolveActor('user');

    $this
        ->withResourceType('user-settings')
        ->doDelete($user->userSetting->getKey())
        ->assertStatus(Response::HTTP_FORBIDDEN);
})->with('actorWithRolesProvider');

it('does allow user to read user setting with specific role', function (Closure $getUser) {
    Passport::actingAs($getUser($this));

    /** @var \App\User */
    $user = $this->resolveActor('user');

    $this
        ->withResourceType('user-settings')
        ->doRead($user->userSetting->getKey())
        ->assertOk();
})->with('actorWithRolesProvider');

dataset('actorWithRolesProvider', [
    'group app manager' => [function (TenantedTestCase $test) {
        /** @var \App\User */
        $user = $test->resolveActor('group_app_manager');

        $test->resolveActor('user')->groups()->sync([$user->groups()->value('id')]);

        return $user;
    }],
    'group app support' => [function (TenantedTestCase $test) {
        /** @var \App\User */
        $user = $test->resolveActor('group_app_support');

        $test->resolveActor('user')->groups()->sync([$user->groups()->value('id')]);

        return $user;
    }],
    'tenant app manager' => [function (TenantedTestCase $test) {
        /** @var \App\User */
        $user = $test->resolveActor('tenant_app_manager');

        $test->resolveActor('user')->groups()->sync([$user->groups()->value('id')]);

        return $user;
    }],
    'registered user' => [
        fn (TenantedTestCase $test) => $test->resolveActor('user'),
    ],
]);
