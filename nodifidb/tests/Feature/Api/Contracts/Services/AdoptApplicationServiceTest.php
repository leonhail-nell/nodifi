<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Events\Application\Adopted;
use App\Events\Services\TriggeredService;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

class AdoptApplicationServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MocksGuzzle;

    /** @test */
    public function it_can_run_adopt_application_service_with_schema_assertion()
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
            ->assertJsonSchema('schemas/services/adopt-application.json');

        $this->assertTrue($application->fresh()->owner->is($user));

        Event::assertDispatched(
            TriggeredService::class, fn (TriggeredService $event) => $event->eventName === 'run.adopt'
        );

        Event::assertDispatched(Adopted::class, function (Adopted $event) use ($application, $user) {
            return $event->application->is($application)
                && $event->user->is($user)
                && $event->eventName === 'applications.adopted';
        });
    }
}
