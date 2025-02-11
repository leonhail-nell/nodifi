<?php

namespace Tests\Feature\Filtering;

use App\Models\Application\Application;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\TenantedTestCase;

class MyAppsTest extends TenantedTestCase
{
    use FiltersJsonApiRequests;
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->actor = $this->resolveActor('admin'));
    }

    public static function filterProvider(): array
    {
        return [
            'drafts' => [['draft', 'withLoan'], '[archived-at=null;sub.sf-lead=null;loan!=null;owner.active=1]', ['submitted', 'settled', 'lost', 'archive', 'scenario']],
            'submitted' => [['submitted'], '[archived-at=null;sub.sf-lead!=null;sub.status!=Closed;sub.status!=Closed - Lost;sub.status!=Closed - Won;sub.stage!=Won;sub.stage!=Lost;owner.active=1]', []],
            'settled' => [['settled'], '[[sub.sf-opportunity!=null;sub.status=Closed;sub.stage=Won],sub.status=Closed - Won;archived-at=null;owner.active=1]', []],
            'lost' => [['lost'], '[[sub.sf-lead!=null;sub.status=Closed;sub.stage=Lost],sub.status=Closed - Lost;archived-at=null;owner.active=1]', []],
            'archive' => [['archived'], '[archived-at!=null;owner.active=1]', []],
            'scenario' => [['scenario'], '[archived-at=null;sub.sf-scenario!=null;loan=null;owner.active=1]', []],
            'filter' => [['whereIsBarney', 'owned', 'withLoan'], '[archived-at=null;sub.sf-lead=null;loan!=null;owner.active=1;[leads.name~barney,businesses.business-legal-name~barney,businesses.registered-business-name~barney,people.first-name~barney,people.last-name~barney,leads.person-1-first-name~barney,leads.person-1-last-name~barney]]', []],
        ];
    }

    #[DataProvider('filterProvider')]
    #[Test]
    public function it_returns_my_applications(array $states, string $filter, array $otherApps): void
    {
        $application = Application::factory()->states($states)->create([
            'owner_user_id' => $this->actor->id,
        ]);

        // Each filter should return only the dataset under test.
        // Create an application for the remaining datasets so
        // that we can verify that the behaviour is correct.
        collect($this->filterProvider())
            ->filter(fn ($value, $key) => in_array($key, $otherApps))
            ->each(function ($dataset) {
                Application::factory()->states($dataset[0])->create([
                    'owner_user_id' => $this->actor->id,
                ]);
            });

        $this
            ->withResourceType('users')
            ->doReadRelated($this->actor, 'applications', ['filter' => [$filter]])
            ->willSeeType('applications')
            ->assertFetchedMany($application);
    }
}
