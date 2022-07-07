<?php

namespace Tests\Feature\Api;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

class RelationshipModificationTest extends TenantedTestCase
{
    use YieldsResources;
    use MakesJsonApiRequests;

    public function actor(): User
    {
        return $this->resolveActor('admin');
    }

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->actor());
    }

    protected function createValidationRule(string $resource): void
    {
        FactoryHelpers::factory('validation-rules')->create([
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

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_requires_one_and_only_one_related_resource(string $resource)
    {
        $this->createValidationRule($resource);

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => FactoryHelpers::factory('groups')->state('can-own-applications')->create()->getKey(),
            ]))
            ->assertStatus(422)
            ->assertJsonFragment([
                'message' => "Applications must have at least 1 and no more than 1 {$resource}(s)",
            ]);
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_disallows_more_than_one_when_one_and_only_one_are_required(string $resource)
    {
        $this->createValidationRule($resource);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = FactoryHelpers::factory($resource)->times(2)->create();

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
            ->assertStatus(422)
            ->assertJsonFragment([
                'message' => "Applications must have at least 1 and no more than 1 {$resource}(s)",
            ]);
    }

    /**
     * @test
     * @dataProvider famRelatedResourceProvider
     */
    public function it_cannot_delete_a_related_resource(string $resource, string $relationship)
    {
        $resource = Str::plural($resource);
        $onDeleteCascadeResource = ['boxes', 'bids', 'loans', 'bid-lenders', 'lender-subs'];

        $related = FactoryHelpers::factory($resource)->state('with-application')->create();
        $application = $related->application;

        if (!in_array($resource, $onDeleteCascadeResource)) {
            
            $this
            ->withResourceType('applications')
            ->doRemoveFromRelationship($application->getKey(), $resource, [
                $relationship => [
                    [
                        'type' => $resource,
                        'id' => (string) $related->getKey(),
                    ],
                ],
            ])
            ->assertForbidden();
        }else{
            $this->assertTrue(true);
        }
    }

    /**
     * @test
     * @dataProvider famRelatedResourceProvider
     */
    public function it_cannot_create_a_related_application_resource(string $resource, string $relationship)
    {
        $this->createValidationRule($resource);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->doAddToRelationship($application->getKey(), $resource, $attributes = FactoryHelpers::apiFactory($resource))
            ->assertForbidden();

        $this->assertTrue(
            $application
                ->whereHas($relationship, fn ($q) => $q->where(FactoryHelpers::normalise($attributes)->toArray()))
                ->doesntExist()
        );
    }

    /**
     * @test
     * @dataProvider famRelatedResourceProvider
     */
    public function it_cannot_replace_a_related_application_resource(string $resource, string $relationship)
    {
        $this->createValidationRule($resource);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->doReplaceRelationship($application->getKey(), $resource, $attributes = FactoryHelpers::apiFactory($resource))
            ->assertForbidden();

        $this->assertTrue(
            $application
                ->whereHas($relationship, fn ($q) => $q->where(FactoryHelpers::normalise($attributes)->toArray()))
                ->doesntExist()
        );
    }
}
