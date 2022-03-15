<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\BidLender;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Database\Eloquent\Model;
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

        $this->application = FactoryHelpers::factory('applications')
            ->create([
                'owner_user_id' => $this->actor->getKey(),
            ]);
    }

    /**
     * @test
     * @dataProvider resources
     **/
    public function can_create_a_resource(string $resource, string $relationship)
    {
        if (in_array($resource, ['boxes'])) {
            $this->markTestSkipped('Creating a `boxes` resource requires external API call.');
        }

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
        $related = $this->attachRelationship($resource, $relationship);

        $this
            ->withResourceType($resource)
            ->doRead($related->getKey(), [], $this->authenticateAsActor())
            ->assertFetchedOne($related)
            ->assertOk();
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function can_update_a_resource(string $resource, string $relationship)
    {
        $related = $this->attachRelationship($resource, $relationship);

        $payload = $this->payload("fam/update-{$resource}", [
            'id' => $related->getKey(),
        ]);

        if (empty($payload)) {
            $this->markTestIncomplete("Ensure that the fam/update-{$resource} resource payload exists");
        }

        $this
            ->withResourceType($resource)
            ->doUpdate($payload, [], $this->authenticateAsActor())
            ->assertOk();

        $this->assertTrue(
            $this->application->whereHas($relationship, function ($query) use ($related, $payload) {
                $query->where(array_merge([
                    'id' => $related->getKey(),
                ], $this->normaliseAttributes(data_get($payload, 'attributes'))));
            })->exists()
        );
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function can_delete_a_resource(string $resource, string $relationship)
    {
        $related = $this->attachRelationship($resource, $relationship);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey(), [], $this->authenticateAsActor())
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

    protected function attachBidLenders(Application $application): BidLender
    {
        /** @var \App\Models\Application\Bid $bid */
        $bid = $application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        return $bid->bidLenders()->save(
            FactoryHelpers::factory('bid-lenders')->make()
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

    protected function attachRelationship(
        string $resource,
        string $relationship,
        ?Application $application = null
    ): Model {
        $application ??= $this->application;
        $override = 'attach'.Str::studly($relationship);

        if (method_exists($this, $override)) {
            return $this->{$override}($application);
        }

        return $application->{$relationship}()->save(
            FactoryHelpers::factory($resource)->make()
        );
    }

    /**
     * Convert kebab-cased payload attributes to snake-cased database field names.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    protected function normaliseAttributes($attributes): array
    {
        return collect((array) $attributes)
            ->mapWithKeys(function ($value, $key) {
                return [str_replace('-', '_', $key) => $value];
            })
            ->all();
    }
}
