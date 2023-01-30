<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class PurchaseTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_list_purchase_resource()
    {
        $purchase = FactoryHelpers::factory('purchases')->state('with-application')->create();
        $purchase->kind()->associate('13-18')->save();

        $this
            ->withResourceType('purchases')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/purchase.index.json');
    }

    /** @test */
    public function it_can_show_purchase_resource()
    {
        $purchase = FactoryHelpers::factory('purchases')->state('with-application')->create();
        $purchase->kind()->associate('13-18')->save();

        $this
            ->withResourceType('purchases')
            ->doRead($purchase->getKey())
            ->assertOk()
            ->assertFetchedOne($purchase)
            ->assertJsonSchema('schemas/purchase.show.json');
    }

    /**
     * @test
     *
     * @dataProvider purchaseKnownDataProvider
     */
    public function it_sets_valid_purchase_known_enum_values(?string $purchaseKnown)
    {
        /** @var \App\Models\Application\Purchase */
        $purchase = FactoryHelpers::factory('purchases')->state('with-application')->create([
            'purchase_known' => $purchaseKnown,
        ]);

        $this
            ->withResourceType('purchases')
            ->doRead($purchase->getKey())
            ->assertOk()
            ->assertFetchedOne($purchase)
            ->assertJsonSchema('schemas/purchase.show.json');
    }

    /**
     * @test
     *
     * @dataProvider conditionDataProvider
     */
    public function it_sets_valid_condition_enum_values(?string $condition)
    {
        /** @var \App\Models\Application\Purchase */
        $purchase = FactoryHelpers::factory('purchases')->state('with-application')->create([
            'condition' => $condition,
        ]);

        $this
            ->withResourceType('purchases')
            ->doRead($purchase->getKey())
            ->assertOk()
            ->assertFetchedOne($purchase)
            ->assertJsonSchema('schemas/purchase.show.json');
    }

    /**
     * @test
     *
     * @dataProvider registrationStateDataProvider
     */
    public function it_sets_valid_registration_state_enum_values(?string $registrationState)
    {
        /** @var \App\Models\Application\Purchase */
        $purchase = FactoryHelpers::factory('purchases')->state('with-application')->create([
            'registration_state' => $registrationState,
        ]);

        $this
            ->withResourceType('purchases')
            ->doRead($purchase->getKey())
            ->assertOk()
            ->assertFetchedOne($purchase)
            ->assertJsonSchema('schemas/purchase.show.json');
    }

    public function purchaseKnownDataProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }

    public function conditionDataProvider(): iterable
    {
        yield 'New' => ['New'];
        yield 'Demo' => ['Demo'];
        yield 'Used' => ['Used'];
        yield 'Null' => [null];
    }

    public function registrationStateDataProvider(): iterable
    {
        yield 'Australian Capital Territory' => ['Australian Capital Territory'];
        yield 'New South Wales' => ['New South Wales'];
        yield 'Northern Territory' => ['Northern Territory'];
        yield 'Queensland' => ['Queensland'];
        yield 'South Australia' => ['South Australia'];
        yield 'Tasmania' => ['Tasmania'];
        yield 'Victoria' => ['Victoria'];
        yield 'Western Australia' => ['Western Australia'];
        yield 'Outside Australia' => ['Outside Australia'];
        yield 'Null' => [null];
    }
}
