<?php

declare(strict_types=1);

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class FillApplicationRolesTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_fills_roles_for_an_application()
    {
        $application = factory(Application::class)
            ->states('consumer-individual')
            ->create([
            ]);

        $response = $this
            // ->withoutExceptionHandling()
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                    'abn' => '1234',
                ],
                $this->authenticateAs($this->resolveActor('admin'))
            );
        // ->assertOk();

        dd($response->json());
    }

    /** @test */
    public function it_fails_with_invalid_request()
    {
    }

    /** @test */
    public function it_fails_when_authorised()
    {
    }

    /** @test */
    public function it_fails_when_unauthenticated()
    {
    }
}
