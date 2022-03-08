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
        $user = $this->b2cUser();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('ownerless')->create();

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-guid' => $application->guid,
                ],
            ], $this->authenticateAs($user))
            ->assertOk()
            ->assertJsonFragment([
                'application-id' => $application->id,
                'application-guid' => $application->guid,
            ]);

        $this->assertTrue($application->fresh()->owner->is($user));
    }

    /** @test */
    public function it_disallows_b2b_users_from_adopting_application_services()
    {
        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

        $actor = $this->getGroupAppManager();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('ownerless')->create();

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-guid' => $application->guid,
                ],
            ], $this->authenticateAs($actor))
            ->assertJsonFragment([
                'message' => 'B2B users cannot adopt applications.',
            ])
            ->assertForbidden();

        $this->assertNull($application->fresh()->owner);
    }

    /** @test */
    public function it_cannot_adopt_an_owned_application()
    {
        $user = $this->b2cUser();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $owner = $application->owner;

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-guid' => $application->guid,
                ],
            ], $this->authenticateAs($user))
            ->assertJsonValidationErrors('application-guid')
            ->assertStatus(422);

        tap($application->refresh(), function (Application $application) use ($user, $owner) {
            $this->assertFalse($application->owner->is($user));
            $this->assertTrue($application->owner->is($owner));
        });
    }

    /** @test */
    public function it_cannot_adopt_an_application_to_a_user_that_does_not_exist()
    {
        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('ownerless')->create();

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-guid' => $application->guid,
                ],
            ], $this->authenticateAs($user))
            ->assertJsonValidationErrors('user-id')
            ->assertStatus(422);

        $this->assertTrue($application->owner()->doesntExist());
            ], $this->authenticateAs($this->b2cUser()))
    }

    /** @test */
    public function it_disallows_guest_access_to_adopt_applications()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('ownerless')->create();

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-guid' => $application->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();
    }
}
