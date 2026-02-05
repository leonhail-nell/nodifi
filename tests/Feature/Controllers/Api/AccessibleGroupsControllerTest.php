<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api;

use App\Models\Application\Group;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Group::query()->delete();
});

it('returns accessible groups for user', function (string $user): void {
    Group::factory()->create([
        'id' => 101,
        'name' => 'Not attached!',
        'slug' => 'not-attached',
        'created_at' => Date::now()->addMinute(),
        'updated_at' => Date::now()->addMinute(),
    ]);

    $this
        ->actingAs($this->resolveActor($user))
        ->getJson(route('api.v2.users.accessible-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())->toMatchSnapshot());
})->with('itReturnsAccessibleGroupsForUserProvider');

it('can filter accessible groups by name', function (): void {
    Group::factory()->create([
        'name' => 'Not attached!',
        'slug' => 'not-attached',
    ]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->getJson(route('api.v2.users.accessible-groups', [
            'filter' => 'not',
        ]))
        ->assertOk()
        ->tap(fn ($response) => $this->assertCount(1, $response->json()));
});

it('can filter accessible groups by user', function (): void {
    $user = $this->resolveActor('user');

    $user->groups()->save(Group::factory()->make([
        'name' => 'Attached!',
        'slug' => 'attached',
    ]));

    Group::factory()->create([
        'name' => 'Not attached!',
        'slug' => 'not-attached',
    ]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->getJson(route('api.v2.users.accessible-groups', [
            'user' => $user->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => $this->assertCount(1, $response->json()));
});

it('handles invalid user', function (): void {
    $user = $this->resolveActor('user');

    $user->groups()->save(Group::factory()->make([
        'name' => 'Attached!',
        'slug' => 'attached',
    ]));

    Group::factory()->create([
        'name' => 'Not attached!',
        'slug' => 'not-attached',
    ]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->getJson(route('api.v2.users.accessible-groups', [
            'user' => 'sadfssfasdfsdgf',
        ]))
        ->assertOk()
        ->tap(fn ($response) => $this->assertCount(2, $response->json()));
});

dataset('itReturnsAccessibleGroupsForUserProvider', function () {
    yield 'user can access groups attached to them' => ['user'];

    yield 'group manager can access groups attached to them' => ['group_app_manager'];

    yield 'tenant manager can access all groups' => ['tenant_app_manager'];

    yield 'admin can access all groups' => ['admin'];
});
