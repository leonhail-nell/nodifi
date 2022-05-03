<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App;
use App\Http\Helpers\Boxapi\BoxAppUser;
use App\Http\Helpers\Boxapi\FakeBoxAppUser;
use App\Models\Application\Application;
use App\Models\Application\BidLender;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Resources;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

abstract class FamResourceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use YieldsResources;

    protected Application $application;

    /** @var callable[] */
    protected array $applicationScaffolds = [];

    abstract public function actor(): User;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();

        Model::unsetEventDispatcher();

        tap($this->actor(), function (User $actor) {
            $actor->load('groups');

            Passport::actingAs($actor);

            $this->application = FactoryHelpers::factory('applications')->make([
                'owner_user_id' => $actor->getKey(),
            ]);

            foreach ($this->applicationScaffolds as $scaffold) {
                $scaffold($this->application, $actor);
            }

            $this->application->save();
        });
    }

    /**
     * @param  (callable(\App\Models\Application\Application, \App\User): void) $callback
     */
    public function scaffoldApplication(callable $callback): void
    {
        $this->applicationScaffolds[] = $callback;
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     **/
    public function can_create_a_resource(string $resource, string $relationship)
    {
        if (in_array($resource, ['boxes'])) {
            App::bind(BoxAppUser::class, FakeBoxAppUser::class);
        }

        if ($resource === 'bid-lenders') {
            $this->canCreateBidLender();

            return;
        }

        $payload = $this->payload("fam/create-{$resource}", [
            'attributes' => ($attributes = FactoryHelpers::apiFactory($resource))->toArray(),
            'applicationId' => $this->application->getKey(),
        ]);

        $this
            ->withResourceType($resource)
            ->doCreate($payload)
            ->assertStatus(201);

        $this->assertSame(1, $this->application->{$relationship}()->count());

        // Box resources have values set from the creation of the external resource
        if ($resource === 'boxes') {
            $this->assertSame(1, Resources::getModel($resource)->count());
        } else {
            $this->assertDatabaseHas(
                Resources::getModel($resource)->getTable(),
                $this->normaliseAttributes($attributes)->toArray()
            );
        }
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_read_a_resource(string $resource, string $relationship)
    {
        $related = $this->attachRelationship($resource, $relationship);

        $this
            ->withResourceType($resource)
            ->doRead($related->getKey())
            ->assertFetchedOne($related);
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_update_a_resource(string $resource, string $relationship)
    {
        if ($resource === 'boxes') {
            App::bind(BoxAppUser::class, FakeBoxAppUser::class);
        }

        $related = $this->attachRelationship($resource, $relationship);

        $payload = $this->payload("fam/update-{$resource}", [
            'id' => $related->getKey(),
            'attributes' => ($attributes = FactoryHelpers::apiFactory($resource))->toArray(),
        ]);

        $this
            ->withResourceType($resource)
            ->doUpdate($payload)
            ->assertOk();

        if ($resource === 'bid-lenders') {
            Resources::getModel('bid-lenders')
                ->where($this->normaliseAttributes($attributes)->toArray())
                ->exists();
        } else {
            $this->assertDatabaseHas(Resources::getModel($resource)->getTable(), array_merge([
                'id' => $related->getKey(),
                'application_id' => $this->application->getKey(),
            ], $this->normaliseAttributes($attributes)->toArray()));
        }
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_delete_a_resource(string $resource, string $relationship)
    {
        $related = $this->attachRelationship($resource, $relationship);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey())
            ->assertStatus(204);

        $this->assertTrue(
            $this->application->has($relationship)->doesntExist()
        );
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
     */
    protected function normaliseAttributes(Collection $attributes): Collection
    {
        return $attributes->mapWithKeys(fn ($value, $key) => [
            str_replace('-', '_', $key) => $value,
        ]);
    }

    protected function canCreateBidLender(?Application $application = null)
    {
        $application ??= $this->application;

        $bid = $application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        $payload = $this->payload('fam/create-bid-lenders', [
            'applicationId' => $application->getKey(),
            'bidId' => $bid->getKey(),
            'attributes' => ($attributes = FactoryHelpers::apiFactory('bid-lenders'))->toArray(),
        ]);

        $this
            ->withResourceType('bid-lenders')
            ->doCreate($payload)
            ->assertStatus(201);

        $this->assertSame(1, $application->bidLenders()->count());
        $this->assertTrue(
            $application
                ->whereHas('bidLenders', fn ($q) => $q->where($this->normaliseAttributes($attributes)->toArray()))
                ->exists()
        );
    }

    protected function cannotCreateBidLender(?Application $application = null)
    {
        $application ??= $this->application;

        $bid = $application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        $payload = $this->payload('fam/create-bid-lenders', [
            'bidId' => $bid->getKey(),
        ]);

        $this
            ->withResourceType('bid-lenders')
            ->doCreate($payload)
            ->assertForbidden();

        $this->assertTrue(
            $application->has('bidLenders')->doesntExist()
        );
    }

    protected function cannotUpdateBidLender(?Application $application = null)
    {
        $application ??= $this->application;

        $bid = $application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        $payload = $this->payload('fam/update-bid-lenders', [
            'id' => $bid->getKey(),
            'attributes' => ($attributes = FactoryHelpers::apiFactory('bid-lenders'))->toArray(),
        ]);

        $this
            ->withResourceType('bid-lenders')
            ->doCreate($payload)
            ->assertForbidden();

        $this->assertTrue(
            $application
                ->whereHas('bidLenders', fn ($q) => $q->where($this->normaliseAttributes($attributes)->toArray()))
                ->doesntExist()
        );
    }
}
