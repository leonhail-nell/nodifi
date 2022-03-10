<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Str;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

abstract class FamResourceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    public const OPERATION_CREATE = 'create';

    public const OPERATION_READ = 'read';

    public const OPERATION_UPDATE = 'update';

    public const OPERATION_DELETE = 'delete';

    protected User $actor;

    protected Application $application;

    abstract public function actor(): User;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->actor();

        $this->application = FactoryHelpers::factory('applications')->create([
            'owner_user_id' => $this->actor->getKey(),
        ]);
    }

    /**
     * @test
     * @dataProvider resources
     **/
    public function can_create_a_resource(string $resource, string $relationship)
    {
        $payload = $this->payload("fam/create-{$resource}", [
            'applicationId' => $this->application->getKey(),
        ]);

        if (empty($payload)) {
            $this->markTestIncomplete("Ensure that the fam/create-{$resource} resource payload exists");
        }

        $this
            ->withResourceType($resource)
            ->doCreate($payload, [], $this->authenticateAsActor())
            ->assertStatus(201);

        $this->assertSame(1, $this->application->{$relationship}()->count());
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function can_read_a_resource(string $resource, string $relationship)
    {
        if ($this->hasOverride(static::OPERATION_READ, $relationship)) {
            $this->useOverride(static::OPERATION_READ, $resource, $relationship);

            return;
        }

        $resourceInstance = $this->application->{$relationship}()->save(
            FactoryHelpers::factory($resource)->make()
        );

        $this
            ->withResourceType($resource)
            ->doRead($resourceInstance->getKey(), [], $this->authenticateAsActor())
            ->assertFetchedOne($resourceInstance)
            ->assertOk();
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function can_update_a_resource(string $resource, string $relationship)
    {
        if ($this->hasOverride(static::OPERATION_UPDATE, $relationship)) {
            $this->useOverride(static::OPERATION_UPDATE, $resource, $relationship);

            return;
        }

        $resourceInstance = $this->application->{$relationship}()->save(
            FactoryHelpers::factory($resource)->make()
        );

        $payload = $this->payload("fam/update-{$resource}", [
            'id' => $resourceInstance->getKey(),
        ]);

        if (empty($payload)) {
            $this->markTestIncomplete("Ensure that the fam/update-{$resource} resource payload exists");
        }

        $this
            ->withResourceType($resource)
            ->doUpdate($payload, [], $this->authenticateAsActor())
            ->assertOk();

        $this->assertTrue(
            $this->application->whereHas($relationship, function ($query) use ($resourceInstance, $payload) {
                $query->where(array_merge([
                    'id' => $resourceInstance->getKey(),
                ], (array) data_get($payload, 'attributes')));
            })->exists()
        );
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function can_delete_a_resource(string $resource, string $relationship)
    {
        if ($this->hasOverride(static::OPERATION_DELETE, $relationship)) {
            $this->useOverride(static::OPERATION_DELETE, $resource, $relationship);

            return;
        }

        $resourceInstance = $this->application->{$relationship}()->save(
            FactoryHelpers::factory($resource)->make()
        );

        $this
            ->withResourceType($resource)
            ->doDelete($resourceInstance->getKey(), [], $this->authenticateAsActor())
            ->assertStatus(204);

        $this->assertTrue(
            $this->application->{$relationship}()->doesntExist()
        );
    }

    /**
     * @return non-empty-array<string, string[]>
     **/
    public function resources(): iterable
    {
        $resources = [];

        foreach (Resources::FAM as $resource) {
            // Resources that are not related to the application
            if (in_array($resource, ['locations'])) {
                continue;
            }

            $resources[$resource] = [$resource, $this->normaliseResource($resource)];
        }

        return $resources;
    }

    protected function readBidLenders(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Bid $bid */
        $bid = $this->application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        $bidLender = $bid->{$relationship}()->save(
            FactoryHelpers::factory('bid-lenders')->make()
        );

        $this
            ->withResourceType($resource)
            ->doRead($bidLender->getKey(), [], $this->authenticateAsActor())
            ->assertFetchedOne($bidLender)
            ->assertOk();
    }

    protected function updateBidLenders(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Bid $bid */
        $bid = $this->application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        $bidLender = $bid->{$relationship}()->save(
            FactoryHelpers::factory('bid-lenders')->make()
        );

        $payload = $this->payload("fam/update-{$resource}", [
            'id' => $bidLender->getKey(),
        ]);

        if (empty($payload)) {
            $this->markTestIncomplete("Ensure that the fam/update-{$resource} resource payload exists");
        }

        $this
            ->withResourceType($resource)
            ->doUpdate($this->payload('fam/update-bid-lenders.json', [
                'id' => $bidLender->getKey(),
            ]), [], $this->authenticateAsActor())
            ->assertFetchedOne($bidLender)
            ->assertOk();
    }

    protected function deleteBidLenders(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Bid $bid */
        $bid = $this->application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        /** @var \App\Models\Application\BidLender $bidLender */
        $bidLender = $bid->{$relationship}()->save(
            FactoryHelpers::factory('bid-lenders')->make()
        );

        $this
            ->withResourceType($resource)
            ->doDelete($bidLender->getKey(), [], $this->authenticateAsActor())
            ->assertStatus(204);

        $this->assertTrue(
            $this->application->bidLenders()->doesntExist()
        );
    }

    protected function normaliseResource(string $resource): string
    {
        switch (true) {
            case $resource === 'bids': return 'bid';
            case $resource === 'boxes': return 'box';
            case $resource === 'loans': return 'loan';
        }

        return Str::camel($resource);
    }

    protected function operationMethod(string $operation, string $relationship): string
    {
        return $operation.Str::studly($relationship);
    }

    protected function hasOverride(string $operation, string $relationship)
    {
        return method_exists($this, $this->operationMethod($operation, $relationship));
    }

    protected function useOverride(string $operation, string $resource, string $relationship): void
    {
        $method = $this->operationMethod($operation, $relationship);

        $this->{$method}($resource, $relationship);
    }
}
