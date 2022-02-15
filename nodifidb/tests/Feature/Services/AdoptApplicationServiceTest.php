<?php

namespace Tests\Feature\Services;

use App\Http\Helpers\Tests\FactoryHelpers;
use App\Models\Application\Application;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

class AdoptApplicationServiceTest extends TenantedTestCase
{
    use MocksGuzzle;
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_adopt_an_ownerless_application()
    {
        /** @var \App\User $actor */
        $actor = $this->resolveActor('group_app_manager');

        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('ownerless')->create([
            'group_id' => $actor->groups()->first()->id,
        ]);

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-id' => $application->guid,
                    'user-id' => $user->id,
                ],
            ], $this->authenticateAs($actor))
            ->assertOk()
            ->assertJsonStructure([
                'message',
                'data' => [
                    'user-id',
                    'application-id',
                    'application-guid',
                ],
            ]);

        $this->assertTrue($application->fresh()->owner->is($user));
    }

    /** @test */
    public function it_cannot_adopt_an_ownerless_application_in_a_group_inaccessible_to_the_actor()
    {
        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

        $actor = $this->getGroupAppManager();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('ownerless')->create();

        $this
            ->withoutExceptionHandling()
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-id' => $application->guid,
                    'user-id' => $user->id,
                ],
            ], $this->authenticateAs($actor))
            ->assertForbidden();

        $this->assertNull($application->fresh()->owner);
    }

    /** @test */
    public function it_cannot_adopt_an_owned_application()
    {
        $user = FactoryHelpers::factory('users')->state('active')->create();
        $application = FactoryHelpers::factory('applications')->state('owned')->create();
        $owner = $application->owner;

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'user-id' => $user->id,
                    'application-id' => $application->guid,
                ],
            ], $this->authenticateAs($user))
            ->assertStatus(422);

        tap($application->refresh(), function (Application $application) use ($user, $owner) {
            $this->assertFalse($application->owner->is($user));
            $this->assertTrue($application->owner->is($owner));
        });
    }

    /** @test */
    public function it_cannot_adopt_an_application_to_a_user_that_does_not_exist()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('ownerless')->create();

        $this
            ->postJson(route('run-service', 'adopt'), [
                'user-id' => 'fakeyfakerson',
                'application-id' => $application->guid,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422);

        $this->assertTrue($application->owner()->doesntExist());
    }

    /** @test */
    public function it_disallows_a_b2b_user_from_allocating_an_application_they_do_not_have_access_to()
    {
        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states('ownerless')->create([
            'group_id' => FactoryHelpers::factory('groups')->state('can-own-applications'),
        ]);

        $actor = $this->resolveActor('group_app_manager');

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'user-id' => $user->id,
                    'application-id' => $application->guid,
                ],
            ], $this->authenticateAs($actor))
            ->assertForbidden();

        $this->assertNull($application->fresh()->owner_user_id);
    }

    /** @test */
    public function it_disallows_a_b2b_user_from_application_an_application_to_a_user_they_do_not_have_access_to()
    {
        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active', 'grouped')->create();

        /* @var */
    }
}
