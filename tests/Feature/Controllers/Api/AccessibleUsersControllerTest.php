<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api;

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

    public function itReturnsAccessibleUsersForUser(): iterable
    {
        yield 'user can access themselves' => ['user'];
        yield 'group manager can access users in their groups' => ['group_app_manager'];
        yield 'tenant manager can access all' => ['tenant_app_manager'];
        yield 'admin can access all' => ['admin'];
    }
}
