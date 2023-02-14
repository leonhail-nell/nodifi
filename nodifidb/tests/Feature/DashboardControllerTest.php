<?php

namespace Tests\Feature\Postman\Authentication;

use App\Models\Application\Application;
use App\User;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class DashboardControllerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();
    }

    /** @test */
    public function it_can_request_in_new_endpoint()
    {
        $this
        ->getJson(
            route('dashboard', [
                'data' => [
                    'user_id' => $this->resolveActor('admin')->id,
                ],
            ]),
            $this->authenticateAs($this->resolveActor('admin'))
        )
        ->assertOk();
    }

    /** @test */
    public function it_validates_inactive_user()
    {
        $user = factory(User::class)->states('registered', 'inactive')->create();

        $response = $this
        ->getJson(
            route('dashboard', [
                'data' => [
                    'user_id' => $user->id,
                ],
            ]),
            $this->authenticateAs($this->resolveActor('admin'))
        )
        ->assertOk()
        ->json();

        $this->assertSame($response['message'], 'Inactive User!');
    }

    /** @test */
    public function it_checks_if_passed_user_has_existing_applications()
    {
        $response = $this
        ->getJson(
            route('dashboard', [
                'data' => [
                    'user_id' => $this->resolveActor('admin')->id,
                ],
            ]),
            $this->authenticateAs($this->resolveActor('admin'))
        )
        ->assertOk()
        ->json();

        $this->assertSame($response['message'], 'User has no existing Applications!');
    }

    /** @test */
    public function it_returns_dashboard_metrics_correctly()
    {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)->states(['review', 'owned'])->create();

        $response = $this
        ->getJson(
            route('dashboard', [
                'data' => [
                    'user_id' => $application->owner_user_id,
                ],
            ]),
            $this->authenticateAs($this->resolveActor('admin'))
        )
        ->assertOk()
        ->json();

        $this->assertMatchesObjectSnapshot($response);
    }
}
