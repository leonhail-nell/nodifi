<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\Box\Box;
use App\Box\DataTransferObjects\Folder;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Lender;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AttachesRelatedResources;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

abstract class FamResource extends TenantedTestCase
{
    use AttachesRelatedResources;
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use YieldsResources;

    /** @var callable[] */
    protected array $applicationScaffolds = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();

        Model::unsetEventDispatcher();

        tap($this->actor(), function (User $actor) {
            $actor->load('groups');

            Passport::actingAs($actor);

            $this->application = Application::factory()->make([
                'owner_user_id' => $actor->getKey(),
            ]);

            foreach ($this->applicationScaffolds as $scaffold) {
                $scaffold($this->application, $actor);
            }

            $this->application->save();

            $this->mock(Box::class)
                ->shouldReceive('createFolder')
                ->andReturn(new Folder(['id' => 1, 'name' => 'Folder']))
                ->shouldReceive('token')
                ->andReturn('abc123');
        });
    }

    abstract public function actor(): User;

    /**
     * @param  (callable(\App\Models\Application\Application, \App\User): void)  $callback
     */
    public function scaffoldApplication(callable $callback): void
    {
        $this->applicationScaffolds[] = $callback;
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_create_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        if ($resource === 'bid-lenders') {
            $this->canCreateBidLender();

            return;
        }

        $this
            ->withResourceType($resource)
            ->doCreate($payload = $this->payload("fam/create-{$resource}", [
                'applicationId' => $this->application->getKey(),
                'assisterId' => Assister::value('id'),
                'lenderId' => Lender::value('id'),
            ]))
            ->assertStatus(Response::HTTP_CREATED);

        $attributes = collect($payload->attributes)->asResource($resource);

        $this->assertSame(1, $this->application->{$method}()->count());

        // Box resources have values set from the creation of the external resource
        if ($resource === 'boxes') {
            $this->assertDatabaseCount(Resources::getClass($resource), 1);
        } else {
            $this->assertDatabaseHas(
                Resources::getClass($resource),
                FactoryHelpers::normalise($attributes)->toArray()
            );
        }
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_read_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $related = $this->attachRelationship($resource, $method, application: null, model: $model);

        $this
            ->withResourceType($resource)
            ->doRead($related->getKey())
            ->assertFetchedOne($related);
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_update_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $related = $this->attachRelationship($resource, $method, application: null, model: $model);

        $payload = $this->payload("fam/update-{$resource}", [
            'id' => $related->getKey(),
        ]);

        $attributes = collect($payload->attributes)->asResource($resource);

        $this
            ->withResourceType($resource)
            ->doUpdate($payload)
            ->assertOk();

        if ($resource === 'bid-lenders') {
            BidLender::where(FactoryHelpers::normalise($attributes)->toArray())->exists();
        } else {
            $this->assertDatabaseHas(Resources::getClass($resource), array_merge([
                'id' => $related->getKey(),
                'application_id' => $this->application->getKey(),
            ], FactoryHelpers::normalise($attributes)->toArray()));
        }
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_delete_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $related = $this->attachRelationship($resource, $method, application: null, model: $model);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey())
            ->assertStatus(204);

        $this->assertTrue(
            $this->application->has($method)->doesntExist()
        );
    }

    protected function canCreateBidLender(?Application $application = null)
    {
        $application ??= $this->application;

        $bid = $application->bid()->save(
            Bid::factory()->make()
        );

        $payload = $this->payload('fam/create-bid-lenders', [
            'applicationId' => $application->getKey(),
            'bidId' => $bid->getKey(),
        ]);

        $attributes = collect($payload->attributes)->asResource('bid-lenders');

        $this
            ->withResourceType('bid-lenders')
            ->doCreate($payload)
            ->assertStatus(201);

        $this->assertSame(1, $application->bidLenders()->count());
        $this->assertTrue(
            $application
                ->whereHas('bidLenders', fn ($q) => $q->where(FactoryHelpers::normalise($attributes)->toArray()))
                ->exists()
        );
    }

    protected function cannotCreateBidLender(?Application $application = null)
    {
        $application ??= $this->application;

        $bid = $application->bid()->save(
            Bid::factory()->make()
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
            Bid::factory()->make()
        );

        $payload = $this->payload('fam/update-bid-lenders', [
            'id' => $bid->getKey(),
        ]);

        $attributes = collect($payload->attributes)->asResource('bid-lenders');

        $this
            ->withResourceType('bid-lenders')
            ->doCreate($payload)
            ->assertForbidden();

        $this->assertTrue(
            $application
                ->whereHas('bidLenders', fn ($q) => $q->where(FactoryHelpers::normalise($attributes)->toArray()))
                ->doesntExist()
        );
    }
}
