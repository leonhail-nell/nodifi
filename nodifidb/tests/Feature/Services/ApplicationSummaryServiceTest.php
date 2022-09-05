<?php

namespace Tests\Feature\Services;

use App\Nodifi\Enum\Kinds\Expense;
use Illuminate\Support\Arr;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class ApplicationSummaryServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_get_the_summary_with_finance_position_for_a_consumer_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint', 'app-summary')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonStructure([
                'key-information' => [
                    'credit-officer-name',
                    'settlement-officer-name',
                    'settlement-date',
                    'approval-date',
                    'submitted-to-assister-date',
                    'approval-condition',
                    'settlement-docs-req',
                    'updated-at',
                    'total-commission',
                ],
                'loan-details' => [
                    'loans-id',
                    'selected-lender-logo',
                    'budgeted-payment-amount',
                    'actual-required-loan-amount',
                    'actual-payment-frequency',
                    'actual-term-months',
                    'actual-monthly-payments',
                    'actual-payment-terms',
                    'actual-balloon',
                    'actual-base-rate',
                    'actual-customer-rate',
                    'actual-broker-commission-inc-gst',
                    'actual-bank-fees',
                    'actual-broker-fee',
                ],
                'finance-position' => [
                    'servicing' => [
                        'total-income' => [
                            'Jane Smith',
                            'John Smith',
                        ],
                        'total-expenses' => [
                            'general-expense',
                            'financial-expense',
                        ],
                        'total-surplus',
                    ],
                    'asset-position' => [
                        'total-assets',
                        'total-liabilities',
                        'total-net-position',
                    ],
                ],
            ]);
    }

    /** @test */
    public function it_can_get_the_summary_without_finance_position_for_a_commercial_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'commercial-entity', 'app-summary')
            ->create();

        $financePosition = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonStructure([
                'key-information' => [
                    'credit-officer-name',
                    'settlement-officer-name',
                    'settlement-date',
                    'approval-date',
                    'submitted-to-assister-date',
                    'approval-condition',
                    'settlement-docs-req',
                    'updated-at',
                    'total-commission',
                ],
                'loan-details' => [
                    'loans-id',
                    'selected-lender-logo',
                    'budgeted-payment-amount',
                    'actual-required-loan-amount',
                    'actual-payment-frequency',
                    'actual-term-months',
                    'actual-monthly-payments',
                    'actual-payment-terms',
                    'actual-balloon',
                    'actual-base-rate',
                    'actual-customer-rate',
                    'actual-broker-commission-inc-gst',
                    'actual-bank-fees',
                    'actual-broker-fee',
                ],
            ])->json('finance-position');

        $this->assertEmpty($financePosition);
    }

    /** @test */
    public function it_cannot_run_the_service_when_application_id_is_invalid()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => 'test-id-'.$application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertNotFound();
    }

    /** @test */
    public function it_matches_the_total_field_calculation_of_financial_objects()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $servicing = $response->json('finance-position.servicing');
        $assetPosition = $response->json('finance-position.asset-position');

        $this->assertSame('119708.50', data_get($servicing, 'total-income.Jane Smith'));
        $this->assertSame('66932.50', data_get($servicing, 'total-income.John Smith'));

        $this->assertSame('6860.00', data_get($servicing, 'total-expenses.general-expense'));
        $this->assertSame('13000.00', data_get($servicing, 'total-expenses.financial-expense'));

        $this->assertSame('29000.00', data_get($servicing, 'total-surplus'));
        $this->assertSame('182098.00', data_get($assetPosition, 'total-assets'));
        $this->assertSame('109000.00', data_get($assetPosition, 'total-liabilities'));
        $this->assertSame('73098.00', data_get($assetPosition, 'total-net-position'));
    }

    /** @test */
    public function total_income_has_a_maximum_of_two_people()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $application->people()->save(FactoryHelpers::factory('people')->make());

        $this->assertSame(3, $application->people()->count());

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertSame(2, count($response->json('finance-position.servicing.total-income')));
    }

    /** @test */
    public function total_income_returns_a_json_object_contains_income_per_role_related_to_the_application()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEqualsCanonicalizing(
            ['Jane Smith', 'John Smith'],
            array_keys($response->json('finance-position.servicing.total-income'))
        );
    }

    /** @test */
    public function total_expenses_contains_general_expense_and_financial_expense()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $totalExpenses = $response->json('finance-position.servicing.total-expenses');

        $this->assertArrayHasKey('total-expenses', $response->json('finance-position.servicing'));
        $this->assertArrayHasKey('general-expense', $totalExpenses);
        $this->assertArrayHasKey('financial-expense', $totalExpenses);

        $this->assertEqualsCanonicalizing([
            'general-expense'   => '6860.00',
            'financial-expense' => '13000.00',
        ], $totalExpenses);
    }

    /** @test */
    public function total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $totalExpenses = $response->json('finance-position.servicing.total-expenses');

        $this->assertSame('6860.00', data_get($totalExpenses, 'general-expense'));
        $this->assertNotSame('6860.00', data_get($totalExpenses, 'financial-expense'));
    }

    /** @test */
    public function it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'with-financial-objects-without-related-kinds')
            ->create();

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $servicing = $response->json('finance-position.servicing');
        $assetPosition = $response->json('finance-position.asset-position');

        $this->assertEquals('29000.00', data_get($servicing, 'total-surplus'));

        // Since all financial objects have no related kinds, we expect the
        // return of total fields - except for total-surplus - to be zero.
        $this->assertEqualsCanonicalizing([
            'total-income' => [
                'Jane Smith' => '0.00',
            ],
            'total-expenses' => [
                'general-expense' => '0.00',
                'financial-expense' => '0.00',
            ],
        ], Arr::except($servicing, 'total-surplus'));

        $this->assertEqualsCanonicalizing([
            'total-assets' => '0.00',
            'total-liabilities' => '0.00',
            'total-net-position' => '0.00',
        ], $assetPosition);
    }

    /** @test */
    public function total_finance_position_return_values_should_be_always_string_with_2_decimal_places()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $servicing = $response->json('finance-position.servicing');
        $assetPosition = $response->json('finance-position.asset-position');

        $this->assertContainsOnly('string', data_get($servicing, 'total-income'));
        $this->assertDecimalLength(data_get($servicing, 'total-income.Jane Smith'), 2);
        $this->assertDecimalLength(data_get($servicing, 'total-income.John Smith'), 2);

        $this->assertContainsOnly('string', data_get($servicing, 'total-expenses'));
        $this->assertDecimalLength(data_get($servicing, 'total-expenses.general-expense'), 2);
        $this->assertDecimalLength(data_get($servicing, 'total-expenses.financial-expense'), 2);

        $this->assertDecimalLength(data_get($servicing, 'total-surplus'), 2);
        $this->assertContainsOnly('string', array_slice($servicing, 2));

        $this->assertContainsOnly('string', $assetPosition);
        $this->assertDecimalLength(data_get($assetPosition, 'total-assets'), 2);
        $this->assertDecimalLength(data_get($assetPosition, 'total-liabilities'), 2);
        $this->assertDecimalLength(data_get($assetPosition, 'total-net-position'), 2);
    }

    /** @test */
    public function total_expense_excluded_daily_frequency_expenses()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $application->expenses()->save(
            FactoryHelpers::factory('expenses')->state('fuel-card-daily-frequency')->make()
        );

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $totalExpenses = $response->json('finance-position.servicing.total-expenses');

        $this->assertSame('6860.00', data_get($totalExpenses, 'general-expense'));
        $this->assertSame('13000.00', data_get($totalExpenses, 'financial-expense'));
    }

    /** @test */
    public function it_returns_key_information_and_loan_details_with_matched_data()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint', 'app-summary')
            ->create();

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertArrayHasKey('key-information', $response->json());
        $this->assertArrayHasKey('loan-details', $response->json());

        $this->assertEqualsCanonicalizing([
            'credit-officer-name' => 'Test Credit Officer Name',
            'settlement-officer-name' => 'Test Settlement Officer Name',
            'settlement-date' => '2022-07-23',
            'approval-date' => '2022-08-23',
            'submitted-to-assister-date' => '2022-08-23',
            'approval-condition' => 'Approved',
            'settlement-docs-req'=> 'Documents Settled',
            'updated-at' => '2022-08-25 06:05:38',
            'total-commission' => '2644.00',
        ], $response->json('key-information'));

        $this->assertEqualsCanonicalizing([
            'loans-id' => data_get($application, 'loan.id'),
            'selected-lender-logo' => 'lender-logo-angle',
            'budgeted-payment-amount' => '100.00',
            'actual-required-loan-amount' => '35000.00',
            'actual-payment-frequency' => 'Monthly',
            'actual-term-months' => 60,
            'actual-monthly-payments' => '29000.00',
            'actual-payment-terms' => 'In Arrears',
            'actual-balloon' => '2000.00',
            'actual-base-rate' => '6.53',
            'actual-customer-rate' => '9.36',
            'actual-broker-commission-inc-gst' => '1654.00',
            'actual-bank-fees' => '123.00',
            'actual-broker-fee' => '990.00',
        ], $response->json('loan-details'));
    }

    /** @test */
    public function it_handles_invalid_monthly_frequency()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint', 'app-summary')
            ->create();

        $application->expenses()->create([
            'kind_id' => Expense::livingExpenses()->value,
            'payment_frequency' => 'Testingly',
            'payment_amount' => 1000,
        ]);

        $response = $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEqualsCanonicalizing([
            'loans-id' => data_get($application, 'loan.id'),
            'selected-lender-logo' => 'lender-logo-angle',
            'budgeted-payment-amount' => '100.00',
            'actual-required-loan-amount' => '35000.00',
            'actual-payment-frequency' => 'Monthly',
            'actual-term-months' => 60,
            'actual-monthly-payments' => '29000.00',
            'actual-payment-terms' => 'In Arrears',
            'actual-balloon' => '2000.00',
            'actual-base-rate' => '6.53',
            'actual-customer-rate' => '9.36',
            'actual-broker-commission-inc-gst' => '1654.00',
            'actual-bank-fees' => '123.00',
            'actual-broker-fee' => '990.00',
        ], $response->json('loan-details'));
    }

    private function assertDecimalLength(string $value, int $length)
    {
        $value = strlen(substr(strrchr($value, '.'), 1));
        $this->assertSame($length, $value);
    }
}
