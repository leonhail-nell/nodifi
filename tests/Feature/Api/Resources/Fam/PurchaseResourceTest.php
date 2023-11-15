<?php

namespace Tests\Feature\Api\Resources\Fam;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Transmission;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class PurchaseResourceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_create_a_purchase_resource(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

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
                    'transmission' => Transmission::Automatic->value,
                    'fuel_type' => FuelType::Diesel->value,
                    'body_type' => BodyType::Sedan->value,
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
    public function it_can_update_purchase_resource(): void
    {
        $purchase = Purchase::factory()->withApplication()->create();
        $purchase->application->loan()->save(
            Loan::factory()->make()
        );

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
                    'transmission' => Transmission::Automatic->value,
                    'fuel_type' => FuelType::Diesel->value,
                    'body_type' => BodyType::Sedan->value,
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
    public function it_can_delete_any_purchase(): void
    {
        $purchase = Purchase::factory()->withApplication()->create();

        $this
            ->withResourceType('purchases')
            ->doDelete($purchase->getKey())
            ->assertStatus(204);
    }

    /**
     * @test
     *
     * @dataProvider purchaseKnownDataProvider
     */
    public function it_will_check_the_valid_purchase_known_enum_values(?string $purchaseKnown, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();
        $this
            ->withResourceType('purchases')
            ->doCreate([
                'type' => 'purchases',
                'attributes' => [
                    'purchase-known' => $purchaseKnown,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider conditionDataProvider
     */
    public function it_will_check_the_valid_condition_enum_values(?string $condition, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('purchases')
            ->doCreate([
                'type' => 'purchases',
                'attributes' => [
                    'condition' => $condition,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider registrationStateDataProvider
     */
    public function it_will_check_the_valid_registration_state_enum_values(?string $registrationState, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();
        $this
            ->withResourceType('purchases')
            ->doCreate([
                'type' => 'purchases',
                'attributes' => [
                    'registration-state' => $registrationState,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    public function purchaseKnownDataProvider(): iterable
    {
        return [
            'Yes' => ['Yes', 201],
            'No' => ['No', 201],
            'Invalid' => ['Invalid', 422],
            'Null' => [null, 201],
        ];
    }

    public function conditionDataProvider(): iterable
    {
        return [
            'New' => ['New', 201],
            'Demo' => ['Demo', 201],
            'Used' => ['Used', 201],
            'Invalid' => ['Invalid', 422],
            'Null' => [null, 201],
        ];
    }

    public function registrationStateDataProvider(): iterable
    {
        return [
            'Australian Capital Territory' => ['Australian Capital Territory', 201],
            'New South Wales' => ['New South Wales', 201],
            'Northern Territory' => ['Northern Territory', 201],
            'Queensland' => ['Queensland', 201],
            'South Australia' => ['South Australia', 201],
            'Tasmania' => ['Tasmania', 201],
            'Victoria' => ['Victoria', 201],
            'Western Australia' => ['Western Australia', 201],
            'Outside Australia' => ['Outside Australia', 201],
            'Invalid' => ['Invalid', 422],
            'Null' => [null, 201],
        ];
    }
}
