<?php

namespace Tests\Feature\Services;

use App\Models\Application\Group;
use Illuminate\Support\Facades\Cache;
use Spatie\Snapshots\MatchesSnapshots;
use Symfony\Component\HttpFoundation\Response;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class TransferApplicationTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        $group = FactoryHelpers::factory('groups')
            ->states('can-own-applications')
            ->create([
                'name' => 'Transfer Group',
                'slug' => 'transfer-group',
            ]);

        FactoryHelpers::factory('users')
            ->states('registered', 'inactive')
            ->create([
                'username' => 'testing.transfer.registered-inactive',
            ])
            ->groups()
            ->attach($group);

        FactoryHelpers::factory('users')
            ->states('registered', 'active')
            ->create([
                'username' => 'testing.transfer.registered',
            ])
            ->groups()
            ->attach($group);

        FactoryHelpers::factory('users')
            ->states('registered', 'active')
            ->create([
                'username' => 'testing.transfer_and_testing.registered',
            ])
            ->groups()
            ->attach([
                $group->id,
                Group::firstWhere('slug', 'testing-group')->id,
            ]);

        FactoryHelpers::factory('users')
            ->states('group-app-manager', 'active')
            ->create([
                'username' => 'testing.transfer.group_app_manager',
            ])
            ->groups()
            ->attach($group);

        FactoryHelpers::factory('users')
            ->states('group-app-manager', 'active')
            ->create([
                'username' => 'testing.transfer_and_testing.group_app_manager',
            ])
            ->groups()
            ->attach([
                Group::firstWhere('slug', 'testing-group')->id,
                $group->id,
            ]);

        FactoryHelpers::factory('users')
            ->states('admin', 'active')
            ->create([
                'username' => 'testing.transfer.admin',
            ])
            ->groups()
            ->attach([$group->id]);

        Cache::flush();
    }

    /**
     * @test
     *
     * @dataProvider itGetsApplicableUsersProvider
     */
    public function it_gets_applicable_users(string $username)
    {
        $response = $this
            ->getJson(
                route('transfer-application-applicable-users'),
                $this->authenticateAs($this->resolveActor($username))
            )
            ->assertOk();

        $this->assertMatchesObjectSnapshot(
            collect($response->json())
                ->pluck('username')
                ->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider itGetsApplicableGroupsProvider
     */
    public function it_gets_applicable_groups(string $username, string $forUser)
    {
        $response = $this
            ->getJson(
                route('transfer-application-applicable-groups', [
                    'owner-id' => $this->resolveActor($forUser)->id,
                ]),
                $this->authenticateAs($this->resolveActor($username))
            )
            ->assertOk();

        $this->assertMatchesObjectSnapshot(
            collect($response->json())
                ->pluck('name')
                ->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider itCanTransferAnApplicationProvider
     */
    public function it_can_transfer_an_application(
        string $username,
        string $fromUsername,
        string $fromGroupSlug,
        string $toUsername,
        string $toGroupSlug
    ) {
        $fromUser = $this->resolveActor($fromUsername);
        $fromGroup = Group::where('slug', $fromGroupSlug)->first();
        $toUser = $this->resolveActor($toUsername);
        $toGroup = Group::where('slug', $toGroupSlug)->first();

        $application = FactoryHelpers::factory('applications')
            ->states('consumer-individual')
            ->create([
                'owner_user_id' => $fromUser->id,
                'group_id' => $fromGroup->id,
            ]);

        $response = $this
            ->postJson(route('transfer-application'), [
                'application-guid' => $application->guid,
                'owner-id' => $toUser->id,
                'group-id' => $toGroup->id,
            ], $this->authenticateAs($this->resolveActor($username)))
            ->assertOk()
            ->assertJsonFragment([
                'user-id' => $toUser->id,
                'group-id' => $toGroup->id,
                'application-guid' => $application->guid,
                'application-id' => $application->id,
            ]);

        with($application->refresh(), function ($application) use ($toUser, $toGroup) {
            $this->assertEquals($toUser->id, $application->owner->id);
            $this->assertEquals($toGroup->id, $application->group->id);
        });
    }

    /**
     * @test
     *
     * @dataProvider itAuthorizesTransferApplicationProvider
     */
    public function it_authorizes_transfer_application(
        string $username,
        string $fromUsername,
        string $fromGroupSlug,
        string $toUsername,
        string $toGroupSlug
    ) {
        $fromUser = $this->resolveActor($fromUsername);
        $fromGroup = Group::firstWhere('slug', $fromGroupSlug);
        $toUser = $this->resolveActor($toUsername);
        $toGroup = Group::firstWhere('slug', $toGroupSlug);

        $application = FactoryHelpers::factory('applications')
            ->states('consumer-individual')
            ->create([
                'owner_user_id' => $fromUser->id,
                'group_id' => $fromGroup->id,
            ]);

        $this
            ->postJson(route('transfer-application'), [
                'application-guid' => $application->guid,
                'owner-id' => $toUser->id,
                'group-id' => $toGroup->id,
            ], $this->authenticateAs($this->resolveActor($username)))
            ->assertForbidden();

        with($application->refresh(), function ($application) use ($fromUser, $fromGroup) {
            $this->assertEquals($fromUser->id, $application->owner->id);
            $this->assertEquals($fromGroup->id, $application->group->id);
        });
    }

    /**
     * @test
     *
     * @dataProvider itValidatesTransferApplicationProvider
     */
    public function it_validates_transfer_application(
        $applicationGuid,
        $ownerId,
        $groupId,
        array $invalidFields
    ) {
        FactoryHelpers::factory('applications')
            ->states('consumer-individual')
            ->create([
                'guid' => $applicationGuid,
                'owner_user_id' => $this->resolveActor('admin')->id,
                'group_id' => Group::firstWhere('slug', 'testing-group')->id,
            ]);

        $this
            ->postJson(route('transfer-application'), [
                'application-guid' => $applicationGuid,
                'owner-id' => $ownerId,
                'group-id' => $groupId,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', $invalidFields);
    }

    /**
     * @test
     *
     * @dataProvider itValidatesApplicableGroups
     */
    public function it_validates_applicable_groups($ownerId, array $invalidFields)
    {
        $this
            ->getJson(
                route('transfer-application-applicable-groups', [
                    'owner-id' => $ownerId,
                ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', $invalidFields);
    }

    /**
     * @test
     *
     * @dataProvider itAuthenticatesProvider
     */
    public function it_authenticates(string $routeMethod, string $routeName)
    {
        $this
            ->json($routeMethod, route($routeName))
            ->assertUnauthorized();
    }

    public function itGetsApplicableUsersProvider(): iterable
    {
        yield 'user with read own user permissions' => [
            'transfer.registered',
        ];

        yield 'user with read own user permissions 2' => [
            'user',
        ];

        yield 'user with read group user permissions' => [
            'transfer.group_app_manager',
        ];

        yield 'user with read group user permissions 2' => [
            'group_app_manager',
        ];

        yield 'user with read group user permissions in both groups' => [
            'transfer_and_testing.group_app_manager',
        ];

        yield 'user with read all user permissions' => [
            'transfer.admin',
        ];

        yield 'user with read all user permissions 2' => [
            'admin',
        ];
    }

    public function itGetsApplicableGroupsProvider(): iterable
    {
        yield 'user with read own permission for themself' => [
            'transfer.registered',
            'transfer.registered',
        ];

        yield 'user with read own permissions for user in same group' => [
            'transfer.registered',
            'transfer.group_app_manager',
        ];

        yield 'user with read own permissions for user in other group' => [
            'transfer.registered',
            'user',
        ];

        yield 'user with read group permissions for themself' => [
            'transfer.group_app_manager',
            'transfer.group_app_manager',
        ];

        yield 'user with read group permissions for user in same group' => [
            'transfer.group_app_manager',
            'transfer_and_testing.group_app_manager',
        ];

        yield 'user with read group permissions for user in other group' => [
            'transfer.group_app_manager',
            'user',
        ];

        yield 'user with read group permissions for themself (two groups)' => [
            'transfer_and_testing.group_app_manager',
            'transfer_and_testing.group_app_manager',
        ];

        yield 'user with read group permissions for user in same group (two groups)' => [
            'transfer_and_testing.group_app_manager',
            'user',
        ];

        yield 'user with read group permissions for admin user in same group (two groups)' => [
            'transfer_and_testing.group_app_manager',
            'admin',
        ];

        yield 'user with read all permissions for user' => [
            'admin',
            'transfer.registered',
        ];
    }

    public function itAuthenticatesProvider(): iterable
    {
        yield 'Applicable users' => [
            'get',
            'transfer-application-applicable-users',
        ];

        yield 'Applicable Groups' => [
            'get',
            'transfer-application-applicable-groups',
        ];

        yield 'Transfer application' => [
            'post',
            'transfer-application',
        ];
    }

    public function itCanTransferAnApplicationProvider(): iterable
    {
        yield 'Admin transfers application user and group' => [
            'admin',
            'user',
            'testing-group',
            'transfer.registered',
            'transfer-group',
        ];

        yield 'Admin transfers application user' => [
            'admin',
            'user',
            'testing-group',
            'group_app_manager',
            'testing-group',
        ];

        yield 'Admin transfers application group' => [
            'admin',
            'transfer_and_testing.group_app_manager',
            'testing-group',
            'transfer_and_testing.group_app_manager',
            'transfer-group',
        ];

        yield 'Group manager transfers application user and group' => [
            'transfer_and_testing.group_app_manager',
            'transfer.registered',
            'transfer-group',
            'user',
            'testing-group',
        ];
    }

    public function itAuthorizesTransferApplicationProvider(): iterable
    {
        yield 'User transferring application' => [
            'user',
            'admin',
            'testing-group',
            'transfer.admin',
            'transfer-group',
        ];

        yield 'Auth user can\'t read new user' => [
            'transfer_and_testing.registered',
            'transfer_and_testing.registered',
            'transfer-group',
            'user',
            'transfer-group',
        ];

        yield 'Auth user can\'t read current user' => [
            'transfer_and_testing.registered',
            'user',
            'transfer-group',
            'transfer_and_testing.registered',
            'transfer-group',
        ];

        yield 'Auth user can\'t read applications in new group' => [
            'transfer.group_app_manager',
            'transfer_and_testing.registered',
            'transfer-group',
            'transfer_and_testing.registered',
            'testing-group',
        ];

        yield 'Auth user can\'t read applications in current group' => [
            'transfer.group_app_manager',
            'transfer_and_testing.registered',
            'testing-group',
            'transfer_and_testing.registered',
            'transfer-group',
        ];

        yield 'New owner can\'t read applications in new group' => [
            'admin',
            'user',
            'testing-group',
            'user',
            'transfer-group',
        ];
    }

    public function itValidatesTransferApplicationProvider(): iterable
    {
        yield 'Bad Application Guid 1' => [
            'asdf',
            1,
            1,
            ['application-guid'],
        ];

        yield 'Bad Application Guid 2' => [
            12,
            1,
            1,
            ['application-guid'],
        ];

        yield 'Bad Application Guid 3' => [
            null,
            1,
            1,
            ['application-guid'],
        ];

        yield 'Bad user id 1' => [
            '5425ee3b-5084-4344-84c9-383b19ca1f97',
            'asdf',
            1,
            ['owner-id'],
        ];

        yield 'Bad user id 2' => [
            '5425ee3b-5084-4344-84c9-383b19ca1f97',
            9999,
            1,
            ['owner-id'],
        ];

        yield 'Bad group id 1' => [
            '5425ee3b-5084-4344-84c9-383b19ca1f97',
            1,
            'asdf',
            ['group-id'],
        ];

        yield 'Bad group id 2' => [
            '5425ee3b-5084-4344-84c9-383b19ca1f97',
            1,
            9999,
            ['group-id'],
        ];
    }

    public function itValidatesApplicableGroups(): iterable
    {
        yield 'Bad user id 1' => [
            'asdf',
            ['owner-id'],
        ];

        yield 'Bad user id 2' => [
            9999,
            ['owner-id'],
        ];
    }
}
