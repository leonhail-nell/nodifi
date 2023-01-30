<?php

namespace Tests\Feature\Permissions;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class UserResourceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    /**
     * @test
     *
     * @dataProvider userTypeProvider
     */
    public function it_shows_only_permitted_user_resources(string $actor, array $visible)
    {
        Passport::actingAs($this->resolveActor($actor));

        $this
            ->withResourceType('users')
            ->doSearch([])
            ->assertStatus(200)
            ->assertFetchedMany(
                Resources::getModel('users')->whereIn('username', $visible)->pluck('id')
            );
    }

    public function userTypeProvider(): array
    {
        return [
            'regular user' => ['user', ['testing.user']],
            'tenant app manager' => ['tenant_app_manager', ['testing.user', 'testing.admin', 'testing.tenant_app_manager', 'testing.app_viewer', 'testing.user_manager', 'testing.group_app_manager', 'testing.group_user_manager', 'testing.group_app_support']],
            'admin' => ['admin', ['testing.user', 'testing.admin', 'testing.tenant_app_manager', 'testing.app_viewer', 'testing.user_manager', 'testing.group_app_manager', 'testing.group_user_manager', 'testing.group_app_support']],
            'app viewer' => ['app_viewer', ['testing.user', 'testing.admin', 'testing.tenant_app_manager', 'testing.app_viewer', 'testing.user_manager', 'testing.group_app_manager', 'testing.group_user_manager', 'testing.group_app_support']],
            'user manager' => ['user_manager', ['testing.user_manager']],
            'group user manager' => ['group_user_manager', ['testing.group_user_manager']],
            'group app manager' => ['group_app_manager', ['testing.user', 'testing.admin', 'testing.tenant_app_manager', 'testing.app_viewer', 'testing.user_manager', 'testing.group_app_manager', 'testing.group_app_support', 'testing.group_user_manager']],
            'group app support' => ['group_app_support', ['testing.user', 'testing.admin', 'testing.tenant_app_manager', 'testing.app_viewer', 'testing.user_manager', 'testing.group_app_manager', 'testing.group_app_support', 'testing.group_user_manager']],
        ];
    }
}
