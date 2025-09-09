<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\Models\Application\Application;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Str;
use Illuminate\Testing\Assert;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

abstract class IncludeRelatedResource extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use YieldsResources;

    abstract public function actor(): User;

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_includes_the_requested_related_resource(
        string $resource,
        string $relationship,
        string $relationshipName,
        string $model,
    ): void {
        $state = sprintf('with%s', Str::ucfirst($relationship));

        $application = Application::factory()->{$state}()
            ->create()
            ->load($relationship);

        Passport::actingAs($this->actor());

        $response = $this
            ->withResourceType('applications')
            ->doRead($application->getKey(), [
                'include' => $relationshipName,
            ]);

        $response->assertFetchedOne($application);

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
