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
    public function it_can_create_a_purchase_resource()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('purchases')
            ->doCreate([
                'type' => 'purchases',
                'attributes' => [
                    'purchase_known' => 'Yes',
                    'purchase_price' => 686.0,
                    'cash_deposit' => 26073.63,
                    'trade_in_amount' => 1183165.64,
                    'trade_in_description' => 'Aut porro aut optio inventore suscipit quas.',
                    'payout_amount' => 214599307.26,
                    'payout_to' => 'some',
                    'required_loan_amount' => 856.2775881,
                    'description' => 'Dolores fugiat quo quisquam neque.',
                    'condition' => 'New',
                    'year_of_manufacture' => '1987',
                    'make' => 'Ford',
                    'make_code' => 'FOR',
                    'model' => 'Focus',
                    'model_code' => 'A',
                    'variant' => 'Sport',
                    'variant_code' => 'Code',
                    'vin' => 'commodi',
                    'hin' => 'assumenda',
                    'serial_number' => '5570239261497',
                    'engine_number' => '86473811',
                    'registration_number' => '0799410417637',
                    'registration_state' => 'Northern Territory',
                    'nvic' => '05062621',
                    'transmission' => 'sit',
                    'fuel_type' => 'nisi',
                    'body_type' => 'rerum',
                    'colour' => 'green',
                    'odometer' => 7,
                    'hours' => 2,
                    'vendor_known' => 'No',
                    'vendor_name' => 'libero',
                    'vendor_phone' => '+17162001788',
                    'build_date' => '2022-11-22',
                    'compliance_date' => '2022-11-22',
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                    'kind' => [
                        'data' => [
                            'type' => 'kinds',
                            'id' => '13-18',
                        ],
                    ],
                ],
            ])
            ->assertStatus(201)
            ->assertJsonSchema('schemas/purchase.show.json');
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

    /** @test */
    public function it_can_update_purchase_resource()
    {
        $purchase = FactoryHelpers::factory('purchases')->state('with-application')->create();

        $this
            ->withResourceType('purchases')
            ->doUpdate([
                'type' => 'purchases',
                'id' => (string) $purchase->getKey(),
                'attributes' => [
                    'purchase_known' => 'Yes',
                    'purchase_price' => 686.0,
                    'cash_deposit' => 26073.63,
                    'trade_in_amount' => 1183165.64,
                    'trade_in_description' => 'Aut porro aut optio inventore suscipit quas.',
                    'payout_amount' => 214599307.26,
                    'payout_to' => 'some',
                    'required_loan_amount' => 856.2775881,
                    'description' => 'Dolores fugiat quo quisquam neque.',
                    'condition' => 'New',
                    'year_of_manufacture' => '1987',
                    'make' => 'Ford',
                    'make_code' => 'FOR',
                    'model' => 'Focus',
                    'model_code' => 'A',
                    'variant' => 'Sport',
                    'variant_code' => 'Code',
                    'vin' => 'commodi',
                    'hin' => 'assumenda',
                    'serial_number' => '5570239261497',
                    'engine_number' => '86473811',
                    'registration_number' => '0799410417637',
                    'registration_state' => 'Northern Territory',
                    'nvic' => '05062621',
                    'transmission' => 'sit',
                    'fuel_type' => 'nisi',
                    'body_type' => 'rerum',
                    'colour' => 'green',
                    'odometer' => 7,
                    'hours' => 2,
                    'vendor_known' => 'No',
                    'vendor_name' => 'libero',
                    'vendor_phone' => '+17162001788',
                    'build_date' => '2022-11-22',
                    'compliance_date' => '2022-11-22',
                ],
                'relationships' => [
                    'kind' => [
                        'data' => [
                            'type' => 'kinds',
                            'id' => '13-18',
                        ],
                    ],
                ],
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/purchase.show.json');
    }

    /** @test */
    public function it_can_delete_any_purchase()
    {
        $purchase = FactoryHelpers::factory('purchases')->state('with-application')->create();

        $this
            ->withResourceType('purchases')
            ->doDelete($purchase->getKey())
            ->assertStatus(204);
    }
}
