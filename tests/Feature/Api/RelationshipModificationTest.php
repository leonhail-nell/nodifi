<?php

namespace Tests\Feature\Api;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ValidationRule;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AttachesRelatedResources;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

class RelationshipModificationTest extends TenantedTestCase
{
    use AttachesRelatedResources;
    use MakesJsonApiRequests;
    use YieldsResources {
        famRelatedResourceProvider as baseFamRelatedResourceProvider;
    }

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->actor());
    }

    public static function famRelatedResourceProvider(): iterable
    {
        foreach (static::baseFamRelatedResourceProvider() as $resource => $details) {
            $status = Response::HTTP_FORBIDDEN;

            if (in_array($resource, ['boxes', 'loans', 'bids'])) {
                $status = Response::HTTP_METHOD_NOT_ALLOWED;
            }

            yield $resource => array_merge([$status], $details);
        }
    }

    public static function replaceFamRelatedResourceProvider(): iterable
    {
        foreach (static::famRelatedResourceProvider() as $resource => $details) {
            yield $resource => array_merge([Response::HTTP_FORBIDDEN], Arr::except($details, 0));
        }
    }

    public function actor(): User
    {
        return $this->resolveActor('admin');
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_requires_one_and_only_one_related_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $this->createValidationRule($resource);

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => Group::factory()->canOwnApplications()->create()->getKey(),
            ]))
            ->assertError(Response::HTTP_UNPROCESSABLE_ENTITY, [
                'detail' => "Applications must have at least 1 and no more than 1 {$resource}(s)",
            ]);
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_disallows_more_than_one_when_one_and_only_one_are_required(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $this->createValidationRule($resource);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create();

        $related = $model::factory()->count(2)->create();

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->getKey(),
                'relationships' => [
                    $resource => [
                        'data' => $related->map(fn ($record) => [
                            'type' => $resource,
                            'id' => (string) $record->getKey(),
                        ])->toArray(),
                    ],
                ],
            ]))
            ->assertError(Response::HTTP_UNPROCESSABLE_ENTITY, [
                'detail' => "Applications must have at least 1 and no more than 1 {$resource}(s)",
            ]);
    }

    #[DataProvider('famRelatedResourceProvider')]
    #[Test]
    public function it_cannot_delete_a_related_resource(
        int $status,
        string $resource,
        string $relationshipMethod,
        string $relationshipName,
        string $model,
    ): void {
        $application = Application::factory()->create();
        $related = $this->attachRelationship($resource, $relationshipMethod, $application, $model);

        $this
            ->withResourceType('applications')
            ->doRemoveFromRelationship($application->getKey(), $relationshipName, [
                $relationshipName => [
                    [
                        'type' => $resource,
                        'id' => (string) $related->getKey(),
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    #[DataProvider('famRelatedResourceProvider')]
    #[Test]
    public function it_cannot_create_a_related_application_resource(
        int $status,
        string $resource,
        string $relationshipMethod,
        string $relationshipName,
        string $model,
    ): void {
        $this->createValidationRule($resource);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->doAddToRelationship($application->getKey(), $relationshipName, $attributes = FactoryHelpers::apiFactory($resource))
            ->assertStatus($status);

        $this->assertTrue(
            $application
                ->whereHas($relationshipMethod, fn ($q) => $q->where(FactoryHelpers::normalise($attributes)->toArray()))
                ->doesntExist()
        );
    }

    #[DataProvider('replaceFamRelatedResourceProvider')]
    #[Test]
    public function it_cannot_replace_a_related_application_resource(
        int $status,
        string $resource,
        string $relationshipMethod,
        string $relationshipName,
        string $model,
    ): void {
        $this->createValidationRule($resource);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->doReplaceRelationship(
                $application->getKey(),
                $relationshipName,
                $attributes = FactoryHelpers::apiFactory($resource)
            )
            ->assertStatus($status);

        $this->assertTrue(
            $application
                ->whereHas($relationshipMethod, fn ($q) => $q->where(FactoryHelpers::normalise($attributes)->toArray()))
                ->doesntExist()
        );
    }

    protected function createValidationRule(string $resource): void
    {
        ValidationRule::factory()->create([
            'id' => 'test-29',
            'active' => 1,
            'resource' => 'applications',
            'strict' => '1',
            'level' => 'record',
            'value' => 'validator',
            'name' => 'strict_related_required_unit_test',
            'validator' => 'RelatedRequired',
            'data' => [
                'related' => [
                    'relationship' => $resource,
                    'min' => 1,
                    'max' => 1,
                ],
            ],
        ]);
    }
}
