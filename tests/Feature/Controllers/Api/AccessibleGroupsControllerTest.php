<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api;

use App\Models\Application\Group;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns accessible groups for user', function (): void {
    $user = User::factory()
        ->hasAttached(Group::factory([
            'id' => 1148403239205306368,
            'name' => 'Associated with user',
            'slug' => 'associated',
        ]))
        ->active()
        ->create();

    Group::factory()->create([
        'id' => 1148405354894188544,
        'name' => 'Not attached!',
        'slug' => 'not-attached',
        'created_at' => Date::now()->addMinute(),
        'updated_at' => Date::now()->addMinute(),
    ]);

    $this
        ->actingAs($user)
        ->getJson(route('api.v2.users.accessible-groups'))
        ->assertOk()
        ->assertJsonFragment([
            [
                'id' => '1148403239205306368',
                'name' => 'Associated with user',
                'slug' => 'associated',
            ],
        ])
        ->assertjsonmissing([
            [
                'id' => '1148405354894188544',
                'name' => 'Not attached!',
                'slug' => 'not-attached',
            ],
        ]);
});

it('returns accessible groups for group app manager', function (): void {
    $user = User::factory()
        ->hasAttached(Role::firstWhere('name', RoleName::GroupAppManager))
        ->hasAttached(Group::factory([
            'id' => 1148403239205306368,
            'name' => 'Associated with user',
            'slug' => 'associated',
        ]))
        ->active()
        ->create();

    Group::factory()->create([
        'id' => 1148405354894188544,
        'name' => 'not attached!',
        'slug' => 'not-attached',
        'created_at' => Date::now()->addMinute(),
        'updated_at' => Date::now()->addMinute(),
    ]);

    $this
        ->actingAs($user)
        ->getJson(route('api.v2.users.accessible-groups'))
        ->assertOk()
        ->assertJsonFragment([
            [
                'id' => '1148403239205306368',
                'name' => 'Associated with user',
                'slug' => 'associated',
            ],
        ])
        ->assertJsonMissing([
            [
                'id' => '1148405354894188544',
                'name' => 'Not attached!',
                'slug' => 'not-attached',
            ],
        ]);
});

it('returns accessible groups for tenant app manager', function (): void {
    $user = User::factory()
        ->hasAttached(Role::firstWhere('name', RoleName::TenantAppManager))
        ->hasAttached(Group::factory([
            'id' => 1148403239205306368,
            'name' => 'Associated with user',
            'slug' => 'associated',
        ]))
        ->active()
        ->create();

    Group::factory()->create([
        'id' => 1148405354894188544,
        'name' => 'Not attached!',
        'slug' => 'not-attached',
        'created_at' => Date::now()->addMinute(),
        'updated_at' => Date::now()->addMinute(),
    ]);

    $this
        ->actingAs($user)
        ->getJson(route('api.v2.users.accessible-groups'))
        ->assertOk()
        ->assertJsonFragment([
            [
                'id' => '1148403239205306368',
                'name' => 'Associated with user',
                'slug' => 'associated',
            ],
        ])
        ->assertJsonFragment([
            [
                'id' => '1148405354894188544',
                'name' => 'Not attached!',
                'slug' => 'not-attached',
            ],
        ]);
});

it('returns accessible groups for admin', function (): void {
    $user = User::factory()
        ->hasAttached(Role::firstWhere('name', RoleName::Admin))
        ->hasAttached(Group::factory([
            'id' => 1148403239205306368,
            'name' => 'Associated with user',
            'slug' => 'associated',
        ]))
        ->active()
        ->create();

    Group::factory()->create([
        'id' => 1148405354894188544,
        'name' => 'Not attached!',
        'slug' => 'not-attached',
        'created_at' => Date::now()->addMinute(),
        'updated_at' => Date::now()->addMinute(),
    ]);

    $this
        ->actingAs($user)
        ->getJson(route('api.v2.users.accessible-groups'))
        ->assertOk()
        ->assertJsonFragment([
            [
                'id' => '1148403239205306368',
                'name' => 'Associated with user',
                'slug' => 'associated',
            ],
        ])
        ->assertJsonFragment([
            [
                'id' => '1148405354894188544',
                'name' => 'Not attached!',
                'slug' => 'not-attached',
            ],
        ]);
});

it('can filter accessible groups by name', function (): void {
    Group::factory()->create([
        'id' => 1148405354894188544,
        'name' => 'Not attached!',
        'slug' => 'not-attached',
    ]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->getJson(route('api.v2.users.accessible-groups', [
            'filter' => 'not',
        ]))
        ->assertOk()
        ->assertJsonFragment([
            'id' => '1148405354894188544',
            'name' => 'Not attached!',
            'slug' => 'not-attached',
        ])
        ->assertJsonCount(1);
});

it('can filter accessible groups by user', function (): void {
    $user = $this->resolveActor('user');

    $user->groups()->save(Group::factory()->make([
        'id' => 1148405354894188544,
        'name' => 'Attached!',
        'slug' => 'attached',
    ]));

    Group::factory()->create([
        'id' => 1148403239205306368,
        'name' => 'Not attached!',
        'slug' => 'not-attached',
    ]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->getJson(route('api.v2.users.accessible-groups', [
            'user' => $user->id,
        ]))
        ->assertOk()
        ->assertJsonFragment([
            'id' => '1148405354894188544',
            'name' => 'Attached!',
            'slug' => 'attached',
        ])
        ->assertJsonMissing([
            'id' => '1148403239205306368',
            'name' => 'Not attached!',
            'slug' => 'not-attached',
        ]);
});

it('handles inaccessible user lookup', function () {
    $user = User::factory()
        ->hasAttached(Group::factory([
            'id' => 1148414347443806208,
            'name' => 'Other user group',
            'slug' => 'other-user-group',
        ]))
        ->active()
        ->create();

    $this
        ->actingAs($this->resolveActor('user'))
        ->getJson(route('api.v2.users.accessible-groups', [
            'user' => $user->id,
        ]))
        ->assertOk()
        ->assertJsonMissing([
            [
                'id' => '1148414347443806208',
                'name' => 'Other user group',
                'slug' => 'other-user-group',
            ],
        ]);
});

it('handles invalid user', function (): void {
    $user = User::factory()
        ->hasAttached(Group::factory([
            'id' => 1148405354894188544,
            'name' => 'Attached!',
            'slug' => 'attached',
        ]))
        ->active()
        ->create();

    Group::factory()->create([
        'name' => 'Not attached!',
        'slug' => 'not-attached',
    ]);

    $this
        ->actingAs($user)
        ->getJson(route('api.v2.users.accessible-groups', [
            'user' => 'sadfssfasdfsdgf',
        ]))
        ->assertOk()
        ->assertJsonFragment([
            [
                'id' => '1148405354894188544',
                'name' => 'Attached!',
                'slug' => 'attached',
            ],
        ])
        ->assertJsonMissing([
            [
                'id' => '1148403239205306368',
                'name' => 'Not attached!',
                'slug' => 'not-attached',
            ],
        ]);
});
