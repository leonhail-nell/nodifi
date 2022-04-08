<?php

namespace Tests\Feature\Filtering;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\TenantedTestCase;

class MyAppsTest extends TenantedTestCase
{
    use MakesJsonApiRequests;
    use FiltersJsonApiRequests;

    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->actor = $this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_draft_applications()
    {
        $application = FactoryHelpers::factory('applications')->states('draft', 'with-loan')->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $this
            ->withResourceType('users')
            ->doReadRelated(
                $this->actor,
                'applications',
                ['filter' => ['[archived-at=null;sub.sf-lead=null;loan!=null;owner.active=1]']]
            )
            ->willSeeType('applications')
            ->assertFetchedMany($application);
    }
}
