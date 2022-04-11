<?php

namespace Tests\Feature\Filtering;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Database\Eloquent\FactoryBuilder;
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

    /**
     * @test
     * @dataProvider filterProvider
     */
    public function it_returns_my_applications(array $states, string $filter)
    {
        $application = tap(FactoryHelpers::factory('applications'), function (FactoryBuilder $builder) use ($states) {
            if (! empty($states)) {
                $builder->states(...$states);
            }
        })->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $this
            ->withResourceType('users')
            ->doReadRelated($this->actor, 'applications', ['filter' => [$filter]])
            ->willSeeType('applications')
            ->assertFetchedMany($application);
    }

    public function filterProvider(): iterable
    {
        yield 'drafts' => [['draft', 'with-loan'], '[archived-at=null;sub.sf-lead=null;loan!=null;owner.active=1]'];
        yield 'submitted' => [['submitted'], '[archived-at=null;sub.sf-lead!=null;sub.status!=Closed;sub.status!=Closed - Lost;sub.status!=Closed - Won;sub.stage!=Won;sub.stage!=Lost;owner.active=1]'];
        yield 'settled' => [['settled'], '[[sub.sf-opportunity!=null;sub.status=Closed;sub.stage=Won],sub.status=Closed - Won;archived-at=null;owner.active=1]'];
        yield 'lost' => [['lost'], '[[sub.sf-lead!=null;sub.status=Closed;sub.stage=Lost],sub.status=Closed - Lost;archived-at=null;owner.active=1]'];
        yield 'archive' => [['archived'], '[archived-at!=null;owner.active=1]'];
        yield 'scenario' => [['scenario'], '[archived-at=null;sub.sf-scenario!=null;loan=null;owner.active=1]'];
    }
}
