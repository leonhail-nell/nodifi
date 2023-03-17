<?php

declare(strict_types=1);

namespace Tests\Feature\Services;

use App\User;
use Illuminate\Support\Facades\Event;
use Stancl\Tenancy\Events\TenantCreated;
use Tests\TenantedTestCase;

class FillApplicationFeatureFlagTest extends TenantedTestCase
{
    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('admin');
    }

    protected function beforeInitialisingUniversalTenant(): void
    {
        Event::listen(TenantCreated::class, function (TenantCreated $event) {
            $event->tenant->update([
                'features' => [
                    'fill_application' => [
                        'enabled' => false,
                    ],
                ],
            ]);
        });
    }

    /**
     * @test
     */
    public function it_fails_with_feature_flag_disabled()
    {
        $this
            ->postJson(
                route('fill-application-roles'),
                [],
                $this->authenticateAsActor()
            )
            ->assertNotFound();
    }
}
