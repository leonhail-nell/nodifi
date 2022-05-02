<?php

namespace Tests\Feature\Api;

use App\Http\Helpers\Boxapi\BoxAppUser;
use App\Http\Helpers\Boxapi\FakeBoxAppUser;
use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\App;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\Concerns\FlushesJsonApiRequests;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

class CRUDTest extends TenantedTestCase
{
    use FiltersJsonApiRequests;
    use FlushesJsonApiRequests;
    use MakesJsonApiRequests;
    use YieldsResources;

    protected string $resource;

    protected int $id;

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function testScenario(string $resource)
    {
        $this->withoutEvents();

        if (in_array($resource, ['boxes'])) {
            App::bind(BoxAppUser::class, FakeBoxAppUser::class);
        }

        Passport::actingAs($this->resolveActor('admin'));

        $this->resource = $resource;

        $this->createResource();
        $this->updateResource();
        $this->getResource();
        $this->searchResource();
        $this->deleteResource();
    }

    protected function createResource(): void
    {
        $application = FactoryHelpers::factory('applications')->create();

        $replacements = [
            'attributes' => ($attributes = FactoryHelpers::apiFactory($this->resource, [
                'application_id' => $application->getKey(),
            ]))->toArray(),
            'applicationId' => $application->getKey(),
        ];

        if ($this->resource === 'bid-lenders') {
            $replacements['bidId'] = FactoryHelpers::factory('bids')->create()->getKey();
        }

        $this->id = $this
            ->withResourceType($this->resource)
            ->doCreate($this->payload("fam/create-{$this->resource}", $replacements))
            ->assertStatus(201)
            ->json('data.id');

        if (in_array($this->resource, ['boxes'])) {
            $this->assertTrue(Resources::getModel($this->resource)->exists());
        } else {
            $this->assertDatabaseHas(
                Resources::getModel($this->resource)->getTable(),
                $attributes->mapWithKeys(fn ($value, $key) => [str_replace('-', '_', $key) => $value])->toArray()
            );
        }

        $this->flushRequest();
    }

    protected function updateResource(): void
    {
        $this
            ->withResourceType($this->resource)
            ->doUpdate($this->payload("fam/update-{$this->resource}", [
                'attributes' => ($attributes = FactoryHelpers::apiFactory($this->resource))->toArray(),
                'id' => $this->id,
            ]))
            ->assertOk();

        $this->assertDatabaseHas(
            Resources::getModel($this->resource)->getTable(),
            $attributes
                ->mapWithKeys(fn ($value, $key) => [str_replace('-', '_', $key) => $value])
                ->merge(['id' => $this->id])
                ->toArray()
        );

        $this->flushRequest();
    }

    protected function getResource(): void
    {
        $this
            ->withResourceType($this->resource)
            ->doRead($this->id)
            ->assertFetchedOne(['id' => (string) $this->id]);

        $this->flushRequest();
    }

    protected function searchResource(): void
    {
        $this
            ->withResourceType($this->resource)
            ->searchWithFilter("[id={$this->id}]")
            ->assertFetchedMany(['id' => (string) $this->id]);

        $this->flushRequest();
    }

    protected function deleteResource(): void
    {
        $this
            ->withResourceType($this->resource)
            ->doDelete($this->id)
            ->assertNoContent();

        $this->assertDatabaseMissing(Resources::getModel($this->resource)->getTable(), [
            'id' => $this->id,
        ]);

        $this->flushRequest();
    }
}
