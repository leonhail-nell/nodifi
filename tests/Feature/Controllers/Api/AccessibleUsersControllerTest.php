<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $now = Date::now();
    User::query()->update([
        'created_at' => $now,
        'updated_at' => $now,
    ]);
});

it('returns accessible users for user', function (string $user) {
    User::factory()->active()->create([
        'id' => 101,
        'username' => 'testing.not-in-group',
        'email' => 'testing.not-in-group@nodifi.com.au',
        'first_name' => 'testing',
        'last_name' => 'not in group',
        'created_at' => Date::now()->addMinute(),
        'updated_at' => Date::now()->addMinute(),
    ]);

    Passport::actingAs($this->resolveActor($user));

    getJson(route('api.v2.users.accessible-users'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())->toMatchSnapshot());
})->with('itReturnsAccessibleUsersForUserProvider');

it('can filter accessible users', function () {
    User::factory()->active()->create([
        'first_name' => 'bobby',
        'last_name' => 'tables',
        'username' => '\'); drop table users;',
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    getJson(route('api.v2.users.accessible-users', [
        'filter' => '\'); drop table users;',
    ]))
        ->assertOk()
        ->tap(fn ($response) => $this->assertCount(1, $response->json('data')));
});

it('can filter accessible users by group', function () {
    $user = $this->resolveActor('admin');

    $group = Group::factory()->create([
        'name' => 'Another Group',
    ]);

    $user->groups()->save($group);

    $user->factory()->active()->create([
        'first_name' => 'bobby',
        'last_name' => 'tables',
        'username' => '\'); drop table users;',
    ])->groups()->save($group);

    $user->factory()->active()->create([
        'first_name' => 'bobby2',
        'last_name' => 'tables2',
        'username' => '\'); drop table users 2;',
    ])->groups()->save($group);

    Passport::actingAs($user);

    getJson(route('api.v2.users.accessible-users', [
        'groupId' => $group->id,
    ]))
        ->assertOk()
        ->tap(fn ($response) => $this->assertCount(3, $response->json('data')));
});

it('can filter accessible users with multiple groups', function () {
    $user = $this->resolveActor('admin');

    $group1 = Group::factory()->create([
        'name' => 'Group 1',
    ]);

    $group2 = Group::factory()->create([
        'name' => 'Group 2',
    ]);

    $user->factory()->active()->create([
        'first_name' => 'bobby',
        'last_name' => 'bobby i group 1 user',
        'username' => 'bobby',
    ])->groups()->save($group1);

    $user->factory()->active()->create([
        'first_name' => 'jhon',
        'last_name' => 'jhon is group 1 user',
        'username' => 'jhon',
    ])->groups()->save($group1);

    $user->factory()->active()->create([
        'first_name' => 'nick',
        'last_name' => 'nick is group 2 and group 1 user',
        'username' => 'nick',
    ])->groups()->saveMany([$group1, $group2]);

    $user->factory()->active()->create([
        'first_name' => 'jes',
        'last_name' => 'jes is group 2 user',
        'username' => 'jes',
    ])->groups()->save($group2);

    Passport::actingAs($user);

    getJson(route('api.v2.users.accessible-users', [
        'groupId' => $group1->id,
    ]))
        ->assertOk()
        ->tap(fn ($response) => $this->assertCount(3, $response->json('data')));

    getJson(route('api.v2.users.accessible-users', [
        'groupId' => $group2->id,
    ]))
        ->assertOk()
        ->tap(fn ($response) => $this->assertCount(2, $response->json('data')));
});

it('returns empty users for invalid group filter', function () {
    $user = $this->resolveActor('user');

    $group = Group::factory()->create([
        'name' => 'Another Group',
    ]);

    $user->groups()->save($group);

    $user->factory()->active()->create([
        'first_name' => 'bobby',
        'last_name' => 'tables',
        'username' => '\'); drop table users;',
    ])->groups()->save($group);

    Passport::actingAs($user);

    getJson(route('api.v2.users.accessible-users', [
        'groupId' => 'absncddfdf',
    ]))
        ->assertOk()
        ->tap(fn ($response) => $this->assertCount(0, $response->json('data')));
});

it('returns only users who can own applications', function () {
    $user = $this->resolveActor('admin');

    $group = Group::factory()->create([
        'name' => 'Another Group',
    ]);
    $user->groups()->save($group);

    $user->factory()->active()->b2b()->create([
        'first_name' => 'bobby',
        'last_name' => 'tables',
    ])->groups()->save($group);

    Passport::actingAs($user);

    getJson(route('api.v2.users.accessible-users', [
        'showOnlyApplicationOwners' => true,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json('data'))
            ->toBeArray()
            ->toHaveCount(9)
        );
});

it('returns only users who can own applications for specific group and name', function () {
    $user = $this->resolveActor('admin');

    $group = Group::factory()->create([
        'name' => 'Another Group',
    ]);
    $user->groups()->save($group);

    $user->factory()->active()->b2b()->create([
        'first_name' => 'bobby',
        'last_name' => 'tables',
        'email' => 'bobby-tables@email.com',
    ])->groups()->save($group);

    Passport::actingAs($user);

    getJson(route('api.v2.users.accessible-users', [
        'showOnlyApplicationOwners' => true,
        'groupId' => $group->id,
        'filter' => 'bobby',
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json('data'))
            ->toBeArray()
            ->toHaveCount(1)
        );
});

dataset('itReturnsAccessibleUsersForUserProvider', function () {
    yield 'user can access themselves' => ['user'];

    yield 'group manager can access users in their groups' => ['group_app_manager'];

    yield 'tenant manager can access all' => ['tenant_app_manager'];

    yield 'admin can access all' => ['admin'];
});
