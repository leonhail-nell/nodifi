<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api;

use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

class AccessibleUsersControllerTest extends TenantedTestCase
{
    use MatchesSnapshots;

    public function setUp(): void
    {
        parent::setUp();

        $now = Date::now();
        User::query()->update([
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * @test
     *
     * @dataProvider itReturnsAccessibleUsersForUser
     */
    public function it_returns_accessible_users_for_user(string $user): void
    {
        User::factory()->active()->create([
            'id' => 101,
            'username' => 'testing.not-in-group',
            'email' => 'testing.not-in-group@nodifi.com.au',
            'first_name' => 'testing',
            'last_name' => 'not in group',
            'created_at' => Date::now()->addMinute(),
            'updated_at' => Date::now()->addMinute(),
        ]);

        $this
            ->actingAs($this->resolveActor($user))
            ->getJson(route('api.v2.accessible-users'))
            ->assertOk()
            ->tap(fn ($response) => $this->assertMatchesSnapshot($response->json()));
    }

    /**
     * @test
     */
    public function it_can_filter_accessible_users(): void
    {
        User::factory()->active()->create([
            'first_name' => 'bobby',
            'last_name' => 'tables',
            'username' => '\'); drop table users;',
        ]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->getJson(route('api.v2.accessible-users', [
                'filter' => '\'); drop table users;',
            ]))
            ->assertOk()
            ->tap(fn ($response) => $this->assertCount(1, $response->json()));
    }

    /**
     * @test
     */
    public function it_can_filter_accessible_users_by_group(): void
    {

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

        $this
            ->actingAs($user)
            ->getJson(route('api.v2.accessible-users', [
                'groupId' => $group->id,
            ]))
            ->assertOk()
            ->tap(fn ($response) => $this->assertCount(3, $response->json()));
    }

    /**
     * @test
     */
    public function it_can_filter_accessible_users_with_multiple_groups(): void
    {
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

        $this
            ->actingAs($user)
            ->getJson(route('api.v2.accessible-users', [
                'groupId' => $group1->id,
            ]))
            ->assertOk()
            ->tap(fn ($response) => $this->assertCount(3, $response->json()));

        $this
            ->actingAs($user)
            ->getJson(route('api.v2.accessible-users', [
                'groupId' => $group2->id,
            ]))
            ->assertOk()
            ->tap(fn ($response) => $this->assertCount(2, $response->json()));
    }

    /**
     * @test
     */
    public function it_returns_empty_users_for_invalid_group_filter(): void
    {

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

        $this
            ->actingAs($user)
            ->getJson(route('api.v2.accessible-users', [
                'groupId' => 'absncddfdf',
            ]))
            ->assertOk()
            ->tap(fn ($response) => $this->assertCount(0, $response->json()));
    }

    public function itReturnsAccessibleUsersForUser(): iterable
    {
        yield 'user can access themselves' => ['user'];
        yield 'group manager can access users in their groups' => ['group_app_manager'];
        yield 'tenant manager can access all' => ['tenant_app_manager'];
        yield 'admin can access all' => ['admin'];
    }
}
