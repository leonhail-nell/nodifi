<?php

namespace Tests\Feature\Services\SummariseApplication;

use App\Nodifi\Enum\Kinds\Expense;
use Tests\Concerns\FactoryHelpers;

/**
 * @group SummariseApplication
 * @group Services
 */
final class ApplicationSummaryServiceTest extends SummariseApplicationTest
{
    public string $summariseService = 'application-summary';

    /** @test */
    public function it_can_summarise_with_finance_position_for_a_consumer_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint', 'app-summary')
            ->create();

        $this
            ->postJson(route('run-service', $this->summariseService), [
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
                    'actual-total-commission',
                ],
                'loan-details' => [
                    'loans-id',
                    'budgeted-payment-amount',
                    'selected-lender-quote-algorithm-slug',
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
    public function it_can_summarise_without_finance_position_for_a_commercial_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'commercial-entity', 'app-summary')
            ->create();

        $financePosition = $this
            ->postJson(route('run-service', $this->summariseService), [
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
                    'actual-total-commission',
                ],
                'loan-details' => [
                    'loans-id',
                    'budgeted-payment-amount',
                    'selected-lender-quote-algorithm-slug',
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
        parent::it_cannot_run_the_service_when_application_id_is_invalid();
    }

    /** @test */
    public function it_matches_the_total_field_calculation_of_financial_objects()
    {
        parent::it_matches_the_total_field_calculation_of_financial_objects();
    }

    /** @test */
    public function total_income_has_a_maximum_of_two_people()
    {
        parent::total_income_has_a_maximum_of_two_people();
    }

    /** @test */
    public function total_income_returns_a_json_object_contains_income_per_role_related_to_the_application()
    {
        parent::total_income_returns_a_json_object_contains_income_per_role_related_to_the_application();
    }

    /** @test */
    public function total_expenses_contains_general_expense_and_financial_expense()
    {
        parent::total_expenses_contains_general_expense_and_financial_expense();
    }

    /** @test */
    public function total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities()
    {
        parent::total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities();
    }

    /** @test */
    public function it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind()
    {
        parent::it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind();
    }

    /** @test */
    public function total_finance_position_return_values_should_be_always_string_with_2_decimal_places()
    {
        parent::total_finance_position_return_values_should_be_always_string_with_2_decimal_places();
    }

    /** @test */
    public function total_expense_excluded_daily_frequency_expenses()
    {
        parent::total_expense_excluded_daily_frequency_expenses();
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
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertEqualsCanonicalizing([
            'loans-id' => data_get($application, 'loan.id'),
            'budgeted-payment-amount' => '100.00',
            'selected-lender-quote-algorithm-slug' => 'nod-asset-angle',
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
    public function it_returns_key_information_and_loan_details_with_matched_data()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint', 'app-summary')
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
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
            'approval_condition' => 'Approved',
            'settlement_docs_req'=> 'Documents Settled',
            'updated-at' => '2022-08-25 06:05:38',
            'actual-total-commission' => '2644.00',
        ], $response->json('key-information'));

        $this->assertEqualsCanonicalizing([
            'loans-id' => data_get($application, 'loan.id'),
            'budgeted-payment-amount' => '100.00',
            'selected-lender-quote-algorithm-slug' => 'nod-asset-angle',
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
}
