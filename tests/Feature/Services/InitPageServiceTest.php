<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\Theme;
use App\Role;
use Illuminate\Http\Response;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksSnowflakes::class,
)->group('Services');

it('should require authorization when running init page service', function () {
    $this
        ->postJson(route('run-service', 'init-page'), [
            'data' => [
                'type' => 'init-page',
            ],
        ])
        ->assertUnauthorized();
});

it('should require data payload when running init page service', function () {
    $this
        ->postJson(route('run-service', 'init-page'), [], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('should be able to list authenticated users settings', function () {
    /** @var \App\User */
    $user = $this->resolveActor('user');

    $this
        ->postJson(route('run-service', 'init-page'), [
            'data' => [
                'type' => 'init-page',
            ],
        ], $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonFragment([
            'user-settings' => [
                'type' => 'user-settings',
                'id' => $user->userSetting->getKey(),
                'attributes' => [
                    'attach-to-users-on-applications-created' => $user->userSetting->attach_to_users_on_applications_created,
                    'attach-to-users-on-applications-updated' => $user->userSetting->attach_to_users_on_applications_updated,
                    'b2b' => $user->userSetting->b2b,
                    'bid' => $user->userSetting->bid,
                    'can-select-app-commercial-asset' => $user->userSetting->can_select_app_commercial_asset,
                    'can-select-app-commercial-funding' => $user->userSetting->can_select_app_commercial_funding,
                    'can-select-app-consumer-asset' => $user->userSetting->can_select_app_consumer_asset,
                    'can-select-app-consumer-personal' => $user->userSetting->can_select_app_consumer_personal,
                    'can-select-app-inspector' => $user->userSetting->can_select_app_inspector,
                    'can-select-app-owner-others' => $user->userSetting->can_select_app_owner_others,
                    'can-select-app-owner-own' => $user->userSetting->can_select_app_owner_own,
                    'can-select-application' => $user->userSetting->can_select_application,
                    'can-select-integrations' => $user->userSetting->can_select_integrations,
                    'can-select-quote' => $user->userSetting->can_select_quote,
                    'can-select-scenario' => $user->userSetting->can_select_scenario,
                    'can-select-tnf' => $user->userSetting->can_select_tnf,
                    'can-submit-app-others' => $user->userSetting->can_submit_app_others,
                    'can-submit-app-own' => $user->userSetting->can_submit_app_own,
                    'can-select-credit-papers' => $user->userSetting->can_select_credit_papers,
                    'locked-discount' => $user->userSetting->locked_discount,
                    'locked-rate' => $user->userSetting->locked_rate,
                    'asset-broker' => $user->userSetting->asset_broker,
                    'assister' => $user->userSetting->assister,
                    'restrict-to-lightning-lenders' => $user->userSetting->restrict_to_lightning_lenders,
                    'show-on-website' => $user->userSetting->show_on_website,
                ],
            ],
        ]);
});

it('should be able to list authenticated users roles', function () {
    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Role */
    $role = Role::factory()->create([
        'name' => 'Role Test Init Page',
        'id' => 'role-test-init-page-999',
    ]);

    $user->roles()->sync($role);

    $this
        ->postJson(route('run-service', 'init-page'), [
            'data' => [
                'type' => 'init-page',
            ],
        ], $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonFragment([
            'user-roles' => [
                'type' => 'roles',
                'data' => [
                    [
                        'type' => 'roles',
                        'id' => 'role-test-init-page-999',
                        'attributes' => [
                            'name' => 'Role Test Init Page',
                            'active' => 1,
                        ],
                    ],
                ],
            ],
        ]);
});

it('should be able to list authenticated users groups', function () {
    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Group */
    $group = Group::factory()->withEmailTheme()->canOwnApplications()->create([
        'name' => 'A group test',
        'slug' => 'group-test-slug',
    ]);

    $user->groups()->delete();
    $user->groups()->save($group);

    $this
        ->postJson(route('run-service', 'init-page'), [
            'data' => [
                'type' => 'init-page',
            ],
        ], $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonFragment([
            'user-groups' => [
                'type' => 'groups',
                'data' => [
                    [
                        'type' => 'groups',
                        'id' => $group->getKey(),
                        'attributes' => [
                            'name' => 'A group test',
                            'slug' => 'group-test-slug',
                            'group-type' => null,
                            'can-own-applications' => 1,
                            'parent-id' => null,
                            'organisation-id' => null,
                            'active-theme-id' => $group->active_theme_id,
                            'active-email-theme-id' => $group->active_email_theme_id,
                            'settings' => null,
                            'crm' => 'mycrm',
                            'address' => null,
                            'state' => null,
                            'suburb' => null,
                            'mycrm-id' => null,
                        ],
                    ],
                ],
            ],
        ]);
});

it('should be able to list all groups', function () {
    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Group */
    $group = Group::factory()->withEmailTheme()->canOwnApplications()->create([
        'name' => 'A group test',
        'slug' => 'group-test-slug',
    ]);

    $this
        ->postJson(route('run-service', 'init-page'), [
            'data' => [
                'type' => 'init-page',
            ],
        ], $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonFragment([
            'groups' => [
                'type' => 'groups',
                'data' => [
                    [
                        'type' => 'groups',
                        'id' => '1',
                        'attributes' => [
                            'name' => 'Testing Group',
                            'slug' => 'testing-group',
                            'group-type' => null,
                            'can-own-applications' => 1,
                            'parent-id' => null,
                            'organisation-id' => '1',
                            'active-theme-id' => '1',
                            'active-email-theme-id' => null,
                            'settings' => null,
                            'crm' => 'mycrm',
                            'address' => null,
                            'state' => null,
                            'suburb' => null,
                            'mycrm-id' => null,
                        ],
                    ],
                    [
                        'type' => 'groups',
                        'id' => $group->getKey(),
                        'attributes' => [
                            'name' => 'A group test',
                            'slug' => 'group-test-slug',
                            'group-type' => null,
                            'can-own-applications' => 1,
                            'parent-id' => null,
                            'organisation-id' => null,
                            'active-theme-id' => $group->active_theme_id,
                            'active-email-theme-id' => $group->active_email_theme_id,
                            'settings' => null,
                            'crm' => 'mycrm',
                            'address' => null,
                            'state' => null,
                            'suburb' => null,
                            'mycrm-id' => null,
                        ],
                    ],
                ],
            ],
        ]);
});

it('should be able to show active theme', function () {
    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Group */
    $group = Group::factory()->create(['slug' => 'nodifi']);

    /** @var \App\Models\Application\Theme */
    $theme = Theme::factory()->create();

    $group->activeTheme()->associate($theme);
    $theme->groups()->save($group);

    $this
        ->postJson(route('run-service', 'init-page'), [
            'data' => [
                'type' => 'init-page',
            ],
        ], $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonFragment([
            'active-theme' => [
                'type' => 'themes',
                'id' => $theme->getKey(),
                'attributes' => [
                    'mail-config' => null,
                    'organisation-id' => $theme->organisation_id,
                    'name' => $theme->name,
                    'slug' => $theme->slug,
                ],
            ],
        ]);
});
