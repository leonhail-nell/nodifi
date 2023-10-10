<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api;

use App\Models\Application\Group;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

class AccessibleGroupsControllerTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider itReturnsAccessibleGroupsForUser
     */
    public function it_returns_accessible_groups_for_user(string $user): void
    {
        Group::factory()->create([
            'id' => 101,
            'name' => 'Not attached!',
            'slug' => 'not-attached',
            'created_at' => Date::now()->addMinute(),
            'updated_at' => Date::now()->addMinute(),
        ]);

        $this
            ->actingAs($this->resolveActor($user))
            ->getJson(route('api.v2.accessible-groups'))
            ->assertOk()
            ->tap(fn ($response) => $this->assertMatchesSnapshot($response->json()));
    }

    /**
     * @test
     */
    public function it_can_filter_accessible_groups_by_name(): void
    {
        Group::factory()->create([
            'name' => 'Not attached!',
            'slug' => 'not-attached',
        ]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->getJson(route('api.v2.accessible-groups', [
                'filter' => 'not',
            ]))
            ->assertOk()
            ->tap(fn ($response) => $this->assertCount(1, $response->json()));
    }

    /**
     * @test
     */
    public function it_can_filter_accessible_groups_by_user(): void
    {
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
            ->getJson(route('api.v2.accessible-groups', [
                'user' => $user->id,
            ]))
            ->assertOk()
            ->tap(fn ($response) => $this->assertCount(2, $response->json()));
    }

    /**
     * @test
     */
    public function it_handles_invalid_user(): void
    {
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
            ->getJson(route('api.v2.accessible-groups', [
                'user' => 'sadfssfasdfsdgf',
            ]))
            ->assertOk()
            ->tap(fn ($response) => $this->assertCount(3, $response->json()));
    }

    public function itReturnsAccessibleGroupsForUser(): iterable
    {
        yield 'user can access groups attached to them' => ['user'];
        yield 'group manager can access groups attached to them' => ['group_app_manager'];
        yield 'tenant manager can access all groups' => ['tenant_app_manager'];
        yield 'admin can access all groups' => ['admin'];
    }
}
