<?php

namespace Tests\Feature\Api;

use App\Box\Box;
use App\Box\DataTransferObjects\Folder;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Lender;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

class NullFieldsTest extends TenantedTestCase
{
    use MakesJsonApiRequests;
    use YieldsResources;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();

        Passport::actingAs($this->resolveActor('admin'));

        $this->mock(Box::class)
            ->shouldReceive('createFolder')
            ->andReturn(new Folder(['id' => 1, 'name' => 'Folder']))
            ->shouldReceive('token')
            ->andReturn('abc123');
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_create_a_resource_with_all_fields_set_to_null(
        string $resourceType,
        string $method,
        string $relationship,
        string $model,
    ): void {
        if ($resourceType === 'bid-lenders') {
            $attributes = $this->createBidLender($resourceType);
        } else {
            $payload = $this->payload("fam/create-{$resourceType}", [
                'applicationId' => Application::factory()->create()->getKey(),
                'assisterId' => Assister::factory()->create()->getKey(),
                'lenderId' => Lender::factory()->create()->getKey(),
            ]);

            $payload->attributes = $attributes = collect($payload->attributes)->map(fn () => null)->asResource($resourceType);

            $this
                ->withResourceType($resourceType)
                ->doCreate($payload)
                ->assertStatus(201);
        }

        // Box resources are created with attributes returned from an external source
        if (! in_array($resourceType, ['boxes'])) {
            $this->assertDatabaseHas(
                Resources::getClass($resourceType),
                FactoryHelpers::normalise($attributes)->toArray()
            );
        }
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_update_a_resource_with_all_fields_set_to_null(
        string $resourceType,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $resource = $model::factory()->withApplication()->create();
        $attributes = collect($resource->getAttributes())
            ->except(
                'id',
                'created_at',
                'updated_at',
                'origination_fee_financed',
                'risk_fee_financed',
                'ppsr_fee_financed',
                'other_bank_fees_financed',
                'bank_fees_financed',
                'vendor_contact_name',
                'balloon_method',
                'brokerage_method',
                'brokerage_gst_method',
                'is_financed',
                'regular_repayment',
                'is_regular_repayment_adjusted',
                'is_effective_rate_adjusted',
            )
            ->asResource($resourceType);

        $this
            ->withResourceType($resourceType)
            ->doUpdate($this->payload("fam/update-{$resourceType}", [
                'id' => $resource->getKey(),
                'attributes' => FactoryHelpers::normalise(($attributes = $attributes->map(fn () => null)), false)->toArray(),
            ]))
            ->assertOk();

        // Box resources are created with attributes returned from an external source
        if (! in_array($resourceType, ['boxes'])) {
            $this->assertDatabaseHas(
                Resources::getClass($resourceType),
                FactoryHelpers::normalise($attributes)->toArray()
            );
        }
    }

    protected function createBidLender(string $resource): Collection
    {
        /** @var \App\Models\Application\Bid $application */
        $bid = Bid::factory()->withApplication()->create();

        $application = $bid->application;

        $this
            ->withResourceType($resource)
            ->doCreate($this->payload('fam/create-bid-lenders', [
                'applicationId' => $application->getKey(),
                'bidId' => $bid->getKey(),
                'attributes' => ($attributes = collect(BidLender::factory()->make())
                    ->asResource($resource)
                    ->map(fn () => null)
                )->toArray(),
            ]))
            ->assertStatus(201);

        return $attributes;
    }
}
