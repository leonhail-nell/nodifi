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
                        'unit' => 'days',
                        'interval' => 5,
                    ],
                ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk();
    }

    /** @test */
    public function it_returns_dashboard_metrics_correctly()
    {
        /** @var \App\User */
        $user = factory(User::class)->states('registered', 'active')->create([
            'username' => 'testing.transfer.registered',
            'preferred_name' => 'Testy Test',
        ]);
        factory(Application::class)->states(['review'])->create(['owner_user_id' => $user->id]);

        $this->assertMatchesObjectSnapshot(
            $this
                ->getJson(
                    route('dashboard', [
                        'data' => [
                            'unit' => 'days',
                            'interval' => 5,
                        ],
                    ]),
                    $this->authenticateAs($this->resolveActor('transfer.registered'))
                )
                ->assertOk()
            ->json()
        );
    }
}
