<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Foundation\Testing\Assert;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

abstract class IncludeRelatedResourceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use YieldsResources;

    abstract public function actor(): User;

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_includes_the_requested_related_resource(string $resource, string $relationship)
    {
        $application = FactoryHelpers::factory('applications')
            ->state("with-{$relationship}")
            ->create()
            ->load($relationship);

        Passport::actingAs($this->actor());

        $response = $this
            ->withResourceType('applications')
            ->doRead($application->getKey(), [
                'include' => $relationship,
            ]);

        if (in_array($resource, ['bid-lenders', 'lender-subs'])) {
            $response->assertStatus(400);
        } else {
            $response
                ->assertOk()
                ->assertFetchedOne($application);

            Assert::assertArraySubset([
                'included' => [
                    [
                        'type' => $resource,
                        'id' => $application->{$relationship}->first()->getKey(),
                    ],
                ],
            ], $response->json());
        }
    }
}
