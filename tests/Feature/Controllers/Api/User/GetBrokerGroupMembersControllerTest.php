<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\User;

use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Controllers');

describe('Broker Group Members Endpoint', function () {
    it('authenticates the get broker group members endpoint', function () {
        getJson(route('api.v2.users.broker-group-members'))
            ->assertUnauthorized();
    });

    it('returns team members in a broker group', function () {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()
            ->withDefaultGroup()
            ->create([
                'first_name' => 'Foo',
                'last_name' => 'Bar',
                'title' => 'Super Broker',
                'email' => 'foo@bar.test',
                'phone' => '0412 345 678',
                'address' => '123 Idontcare Street, Suburb, 5000',
            ]);

        $user->userSetting()
            ->update([
                'show_on_website' => 1,
            ]);

        getJson(route('api.v2.users.broker-group-members', ['groupId' => $user->defaultGroup->id]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())->toEqualCanonicalizing([[
                'name' => 'Foo Bar',
                'title' => 'Super Broker',
                'email' => 'foo@bar.test',
                'phone' => '0412 345 678',
                'address' => '123 Idontcare Street, Suburb, 5000',
                'photo' => '',
            ]]));
    });

    it('returns team members in a broker group with a preferred name', function () {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()
            ->withDefaultGroup()
            ->create([
                'first_name' => 'Foo',
                'last_name' => 'Bar',
                'preferred_name' => 'I Prefer This',
                'title' => 'Super Broker',
                'email' => 'foo@bar.test',
                'phone' => '0412 345 678',
                'address' => '123 Idontcare Street, Suburb, 5000',
            ]);

        $user->userSetting()
            ->update([
                'show_on_website' => 1,
            ]);

        getJson(route('api.v2.users.broker-group-members', ['groupId' => $user->defaultGroup->id]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())->toEqualCanonicalizing([[
                'name' => 'I Prefer This',
                'title' => 'Super Broker',
                'email' => 'foo@bar.test',
                'phone' => '0412 345 678',
                'address' => '123 Idontcare Street, Suburb, 5000',
                'photo' => '',
            ]]));
    });

    it('returns team members with sensible defaults', function () {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()
            ->withDefaultGroup()
            ->create([
                'first_name' => null,
                'last_name' => null,
                'title' => null,
                'email' => 'foo@bar.test',
                'phone' => null,
                'address' => null,
            ]);

        $user->userSetting()
            ->update([
                'show_on_website' => 1,
            ]);

        getJson(route('api.v2.users.broker-group-members', ['groupId' => $user->defaultGroup->id]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())->toEqualCanonicalizing([[
                'name' => '',
                'title' => '',
                'email' => 'foo@bar.test',
                'phone' => '',
                'address' => '',
                'photo' => '',
            ]]));
    });

    it('validates when an invalid group is provided', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.users.broker-group-members', ['groupId' => '24536978']))
            ->assertBadRequest();
    });

    it('validates when no group is provided', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.users.broker-group-members'))
            ->assertBadRequest();
    });

    it('fails if user is not authorized to access group', function () {
        Passport::actingAs($this->resolveActor('user'));

        $user = User::factory()
            ->withDefaultGroup()
            ->create();

        $user->userSetting()
            ->update([
                'show_on_website' => 1,
            ]);

        getJson(route('api.v2.users.broker-group-members', ['groupId' => $user->defaultGroup->id]))
            ->assertForbidden();
    });
});
