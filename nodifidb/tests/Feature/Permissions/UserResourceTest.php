<?php

namespace Tests\Feature\Permissions;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class UserResourceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    /**
     * @test
     * @dataProvider userTypeProvider
     */
    public function it_shows_only_permitted_user_resources(string $actor, array $visible)
    {
        $this
            ->withResourceType('users')
            ->doSearch([], $this->authenticateAs($this->resolveActor($actor)))
            ->assertStatus(200)
            ->assertFetchedMany(
                Resources::getModel('users')->whereIn('username', $visible)->pluck('id')
            );
    }

    public function userTypeProvider(): array
    {
        return [
            'regular user' => ['user', ['testing.user']],
            'admin' => ['admin', ['testing.user', 'testing.admin', 'testing.app_manager', 'testing.app_viewer', 'testing.user_manager', 'testing.group_app_manager', 'testing.group_user_manager']],
            'app manager' => ['app_manager', ['testing.user', 'testing.admin', 'testing.app_manager', 'testing.app_viewer', 'testing.user_manager', 'testing.group_app_manager', 'testing.group_user_manager']],
            'app viewer' => ['app_viewer', ['testing.user', 'testing.admin', 'testing.app_manager', 'testing.app_viewer', 'testing.user_manager', 'testing.group_app_manager', 'testing.group_user_manager']],
            'user manager' => ['user_manager', ['testing.user_manager']],
            'group user manager' => ['group_user_manager', ['testing.group_user_manager']],
        ];
    }
}
