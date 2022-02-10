<?php

namespace Tests\Feature\Services;

use App\Http\Helpers\Tests\FactoryHelpers;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

class AdoptServiceTest extends TenantedTestCase
{
    use MocksGuzzle;
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_adopt_an_ownerless_application()
    {
        $user = FactoryHelpers::factory('users')->state('active')->create();
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->post(route('run-service', 'adopt'), [
                'data' => [
                    'application-id' => $application->guid,
                    'user-id' => $user->id,
                ],
            ], $this->authenticateAs($user))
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
}
