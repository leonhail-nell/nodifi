<?php

namespace Tests\Feature\Services;

use App\Events\Application\Adopted;
use App\Events\Services\TriggeredService;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class AdoptApplicationServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MocksGuzzle;

    /** @test */
    public function it_can_adopt_an_ownerless_application()
    {
        Event::fake([TriggeredService::class, Adopted::class]);

        $user = $this->b2cUser();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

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

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.adopt'
        );

        Event::assertDispatched(Adopted::class, function (Adopted $e) use ($application, $user) {
            return $e->application->is($application)
                && $e->user->is($user)
                && $e->eventName === $application::EVENTS['adopted'];
        });
    }

    /** @test */
    public function it_disallows_b2b_users_from_adopting_application_services()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-guid' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('group_app_manager')))
            ->assertJsonFragment([
                'message' => 'B2B users cannot adopt applications.',
            ])
            ->assertForbidden();

        $this->assertNull($application->fresh()->owner);

        Event::assertNotDispatched(TriggeredService::class);
    }

    /** @test */
    public function it_cannot_adopt_an_owned_application()
    {
        Event::fake(TriggeredService::class);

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
            ->assertJsonFragment([
                'message' => 'Cannot adopt. Application already has an owner.',
            ])
            ->assertStatus(422);

        tap($application->refresh(), function (Application $application) use ($user, $owner) {
            $this->assertFalse($application->owner->is($user));
            $this->assertTrue($application->owner->is($owner));
        });

        Event::assertNotDispatched(TriggeredService::class);
    }

    /** @test */
    public function it_requires_a_valid_application_guid()
    {
        Event::fake(TriggeredService::class);

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-guid' => 'this-is-not-a-guid',
                ],
            ], $this->authenticateAs($this->b2cUser()))
            ->assertJsonValidationErrors('application-guid');

        Event::assertNotDispatched(TriggeredService::class);
    }

    /** @test */
    public function it_disallows_guest_access_to_adopt_applications()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'adopt'), [
                'data' => [
                    'application-guid' => $application->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
    }
}
