<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('Services');

beforeEach(function () {
    $group = Group::factory()
        ->canOwnApplications()
        ->create([
            'name' => 'Transfer Group',
            'slug' => 'transfer-group',
        ]);

    User::factory()
        ->registered()
        ->inactive()
        ->create([
            'username' => 'testing.transfer.registered-inactive',
        ])
        ->groups()
        ->attach($group);

    User::factory()
        ->registered()
        ->active()
        ->create([
            'username' => 'testing.transfer.registered',
        ])
        ->groups()
        ->attach($group);

    User::factory()
        ->registered()
        ->active()
        ->create([
            'username' => 'testing.transfer_and_testing.registered',
        ])
        ->groups()
        ->attach([
            $group->id,
            Group::firstWhere('slug', 'testing-group')->id,
        ]);

    User::factory()
        ->groupAppManager()
        ->active()
        ->create([
            'username' => 'testing.transfer.group_app_manager',
        ])
        ->groups()
        ->attach($group);

    User::factory()
        ->groupAppManager()
        ->active()
        ->create([
            'username' => 'testing.transfer_and_testing.group_app_manager',
        ])
        ->groups()
        ->attach([
            Group::firstWhere('slug', 'testing-group')->id,
            $group->id,
        ]);

    User::factory()
        ->admin()
        ->active()
        ->create([
            'username' => 'testing.transfer.admin',
        ])
        ->groups()
        ->attach([$group->id]);

    Cache::flush();
});

it('gets applicable users', function (string $username) {
    $response = $this
        ->getJson(
            route('transfer-application-applicable-users'),
            $this->authenticateAs($this->resolveActor($username))
        )
        ->assertOk();

    expect(
        collect($response->json())
            ->pluck('username')
            ->toArray()
    )->toMatchSnapshot();
})->with('itGetsApplicableUsersProvider');

it('gets applicable groups', function (string $username, string $forUser) {
    $response = $this
        ->getJson(
            route('transfer-application-applicable-groups', [
                'owner-id' => $this->resolveActor($forUser)->id,
            ]),
            $this->authenticateAs($this->resolveActor($username))
        )
        ->assertOk();

    expect(
        collect($response->json())
            ->pluck('name')
            ->toArray()
    )->toMatchSnapshot();
})->with('itGetsApplicableGroupsProvider');

it('can transfer an application', function (string $username, string $fromUsername, string $fromGroupSlug, string $toUsername, string $toGroupSlug) {
    $fromUser = $this->resolveActor($fromUsername);
    $fromGroup = Group::where('slug', $fromGroupSlug)->first();
    $toUser = $this->resolveActor($toUsername);
    $toGroup = Group::where('slug', $toGroupSlug)->first();

    $application = Application::factory()
        ->consumerIndividual()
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
        ->assertOk()
        ->assertJsonFragment([
            'user-id' => $toUser->id,
            'group-id' => $toGroup->id,
            'application-guid' => $application->guid,
            'application-id' => $application->id,
        ]);

    with($application->refresh(), function ($application) use ($toUser, $toGroup) {
        expect($application->owner->id)->toEqual($toUser->id);
        expect($application->group->id)->toEqual($toGroup->id);
    });
})->with('itCanTransferAnApplicationProvider');

it('authorizes transfer application', function (string $username, string $fromUsername, string $fromGroupSlug, string $toUsername, string $toGroupSlug) {
    $fromUser = $this->resolveActor($fromUsername);
    $fromGroup = Group::firstWhere('slug', $fromGroupSlug);
    $toUser = $this->resolveActor($toUsername);
    $toGroup = Group::firstWhere('slug', $toGroupSlug);

    $application = Application::factory()
        ->consumerIndividual()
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
        expect($application->owner->id)->toEqual($fromUser->id);
        expect($application->group->id)->toEqual($fromGroup->id);
    });
})->with('itAuthorizesTransferApplicationProvider');

it('validates transfer application', function ($applicationGuid, $ownerId, $groupId, array $invalidFields) {
    Application::factory()
        ->consumerIndividual()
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
})->with('itValidatesTransferApplicationProvider');

it('validates applicable groups', function ($ownerId, array $invalidFields) {
    $this
        ->getJson(
            route('transfer-application-applicable-groups', [
                'owner-id' => $ownerId,
            ]),
            $this->authenticateAs($this->resolveActor('admin'))
        )
        ->assertStatus(Response::HTTP_BAD_REQUEST)
        ->assertJsonPath('fields', $invalidFields);
})->with('itValidatesApplicableGroupsProvider');

it('authenticates', function (string $routeMethod, string $routeName) {
    $this
        ->json($routeMethod, route($routeName))
        ->assertUnauthorized();
})->with('itAuthenticatesProvider');

dataset('itGetsApplicableUsersProvider', function () {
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
});

dataset('itGetsApplicableGroupsProvider', function () {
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
});

dataset('itAuthenticatesProvider', function () {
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
});

dataset('itCanTransferAnApplicationProvider', function () {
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
});

dataset('itAuthorizesTransferApplicationProvider', function () {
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
});

dataset('itValidatesTransferApplicationProvider', function () {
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
});

dataset('itValidatesApplicableGroupsProvider', function () {
    yield 'Bad user id 1' => [
        'asdf',
        ['owner-id'],
    ];

    yield 'Bad user id 2' => [
        9999,
        ['owner-id'],
    ];
});
