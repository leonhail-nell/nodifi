<?php

namespace Tests\Feature\Api\Resources\Fam;

use App\Models\Application\UserSetting;
use App\User;
use Closure;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class UserSettingResourceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_create_a_user_setting_resource(): void
    {
        /** @var \App\User */
        $user = User::factory()->create();
        $user->userSetting()->delete();

        $this
            ->withResourceType('user-settings')
            ->doCreate([
                'type' => 'user-settings',
                'attributes' => [
                    'bid' => 0,
                    'b2b' => 1,
                    'assister' => 0,
                    'locked-rate' => 1,
                    'locked-discount' => 1,
                    'can-submit-app-own' => 1,
                    'can-submit-app-others' => 1,
                    'can-select-app-owner-own' => 1,
                    'can-select-app-owner-others' => 1,
                    'attach-to-users-on-applications-created' => 1,
                    'attach-to-users-on-applications-updated' => 1,
                    'can-select-application' => 1,
                    'can-select-quote' => 1,
                    'can-select-tnf' => 1,
                    'can-select-scenario' => 1,
                    'can-select-app-consumer-asset' => 1,
                    'can-select-app-consumer-personal' => 1,
                    'can-select-app-commercial-asset' => 1,
                    'can-select-app-commercial-funding' => 1,
                    'can-select-app-inspector' => 1,
                    'asset-broker' => 1,
                ],
                'relationships' => [
                    'user' => [
                        'data' => [
                            'type' => 'users',
                            'id' => (string) $user->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus(201)
            ->assertJsonSchema('schemas/user-setting.show.json');
    }

    /** @test */
    public function it_can_update_a_user_setting_resource(): void
    {
        /** @var \App\User */
        $user = User::factory()->create();

        $this
            ->withResourceType('user-settings')
            ->doUpdate([
                'type' => 'user-settings',
                'id' => (string) $user->userSetting->getKey(),
                'attributes' => [
                    'bid' => 0,
                    'assister' => 0,
                    'locked-rate' => 0,
                    'locked-discount' => 0,
                    'can-submit-app-own' => 0,
                    'can-submit-app-others' => 0,
                    'can-select-app-owner-own' => 0,
                    'can-select-app-owner-others' => 0,
                    'attach-to-users-on-applications-created' => 0,
                    'attach-to-users-on-applications-updated' => 0,
                    'can-select-application' => 0,
                    'can-select-quote' => 0,
                    'can-select-tnf' => 0,
                    'can-select-scenario' => 0,
                    'can-select-app-consumer-asset' => 0,
                    'can-select-app-consumer-personal' => 0,
                    'can-select-app-commercial-asset' => 0,
                    'can-select-app-commercial-funding' => 0,
                    'can-select-app-inspector' => 0,
                    'asset-broker' => 0,
                ],
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/user-setting.show.json');
    }

    /** @test */
    public function it_can_delete_any_user_setting(): void
    {
        /** @var \App\Models\Application\UserSetting */
        $userSetting = UserSetting::factory()->create();

        $this
            ->withResourceType('user-settings')
            ->doDelete($userSetting->getKey())
            ->assertStatus(204);
    }

    /**
     * @test
     *
     * @dataProvider actorWithRolesProvider
     */
    public function it_does_not_allow_user_to_update_user_setting_with_specific_role(Closure $getUser): void
    {
        Passport::actingAs($getUser());

        /** @var \App\User */
        $user = $this->resolveActor('user');

        $this
            ->withResourceType('user-settings')
            ->doUpdate([
                'type' => 'user-settings',
                'id' => (string) $user->userSetting->getKey(),
                'attributes' => [],
            ])
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * @test
     *
     * @dataProvider actorWithRolesProvider
     */
    public function it_does_not_allow_user_to_create_user_setting_with_specific_role(Closure $getUser): void
    {
        Passport::actingAs($getUser());

        $this
            ->withResourceType('user-settings')
            ->doCreate([
                'type' => 'user-settings',
                'attributes' => [],
            ])
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * @test
     *
     * @dataProvider actorWithRolesProvider
     */
    public function it_does_not_allow_user_to_delete_user_setting_with_specific_role(Closure $getUser): void
    {
        Passport::actingAs($getUser());

        /** @var \App\User */
        $user = $this->resolveActor('user');

        $this
            ->withResourceType('user-settings')
            ->doDelete($user->userSetting->getKey())
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }

    /**
     * @test
     *
     * @dataProvider actorWithRolesProvider
     */
    public function it_does_allow_user_to_read_user_setting_with_specific_role(Closure $getUser): void
    {
        Passport::actingAs($getUser());

        /** @var \App\User */
        $user = $this->resolveActor('user');

        $this
            ->withResourceType('user-settings')
            ->doRead($user->userSetting->getKey())
            ->assertOk();
    }

    public function actorWithRolesProvider(): iterable
    {
        yield 'group app manager' => [function () {
            /** @var \App\User */
            $user = $this->resolveActor('group_app_manager');

            $this->resolveActor('user')->groups()->sync([$user->groups()->value('id')]);

            return $user;
        }];
        yield 'group app support' => [function () {
            /** @var \App\User */
            $user = $this->resolveActor('group_app_support');

            $this->resolveActor('user')->groups()->sync([$user->groups()->value('id')]);

            return $user;
        }];
        yield 'tenant app manager' => [function () {
            /** @var \App\User */
            $user = $this->resolveActor('tenant_app_manager');

            $this->resolveActor('user')->groups()->sync([$user->groups()->value('id')]);

            return $user;
        }];
        yield 'registered user' => [fn () => $this->resolveActor('user')];
    }
}
