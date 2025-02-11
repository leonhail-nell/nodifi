<?php

namespace Tests\Feature\Services\ApplicationInfo;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Expense;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[Group('ApplicationInfo')]
#[Group('Services')]
final class ApplicationSummaryServiceTest extends ApplicationInfoService
{
    public string $summariseService = 'application-summary';

    #[Test]
    public function it_cannot_run_the_service_when_application_id_is_invalid(): void
    {
        parent::it_cannot_run_the_service_when_application_id_is_invalid();
    }

    #[Test]
    public function it_matches_the_total_field_calculation_of_financial_objects(): void
    {
        parent::it_matches_the_total_field_calculation_of_financial_objects();
    }

    #[Test]
    public function total_income_has_a_maximum_of_two_people(): void
    {
        parent::total_income_has_a_maximum_of_two_people();
    }

    #[Test]
    public function total_income_returns_a_json_object_contains_income_per_role_related_to_the_application(): void
    {
        parent::total_income_returns_a_json_object_contains_income_per_role_related_to_the_application();
    }

    #[Test]
    public function total_expenses_contains_general_expense_and_financial_expense(): void
    {
        parent::total_expenses_contains_general_expense_and_financial_expense();
    }

    #[Test]
    public function total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities(): void
    {
        parent::total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities();
    }

    #[Test]
    public function it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind(): void
    {
        parent::it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind();
    }

    #[Test]
    public function total_finance_position_return_values_should_be_always_string_with_2_decimal_places(): void
    {
        parent::total_finance_position_return_values_should_be_always_string_with_2_decimal_places();
    }

    #[Test]
    public function total_expense_excluded_daily_frequency_expenses(): void
    {
        parent::total_expense_excluded_daily_frequency_expenses();
    }

    #[Test]
    public function it_handles_invalid_monthly_frequency(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()->appSummary()->targetAssister()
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
            ->assertOk()
            ->json('data');

        $this->assertEqualsCanonicalizing([
            'budgeted-payment-amount' => '100.00',
            'selected-lender-quote-algorithm-slug' => 'nod-asset-angle',
            'actual-required-loan-amount' => '65296.00',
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
            'actual-lender-reference' => 'Sample Reference',
            'other-lender-name' => 'Sample PGATest',
            'actual-total-amount-financed' => '66409.00',
        ], data_get($response, 'loan-details'));
    }

    #[Test]
    public function it_returns_key_information_and_loan_details_with_matched_data(): void
    {
        Date::setTestNow('2022-08-25 06:05:38');

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()->appSummary()->targetAssister()
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $this->assertArrayHasKey('key-information', $response);
        $this->assertArrayHasKey('loan-details', $response);

        data_set($response, 'key-information.updated-at', '2022-08-25 06:05:38');

        $this->assertEqualsCanonicalizing([
            'submitted-date' => '2022-08-23',
            'target' => 'Assister',
            'credit-officer-name' => 'Test Credit Officer Name',
            'settlement-officer-name' => 'Test Settlement Officer Name',
            'settlement-date' => '2022-07-23',
            'approval-date' => '2022-08-23',
            'approval_condition' => 'Approved',
            'settlement_docs_req' => 'Documents Settled',
            'updated-at' => '2022-08-25 06:05:38',
            'actual-total-commission' => '2644.00',
            'actual-partner-split' => '39000.00',
        ], data_get($response, 'key-information'));

        $this->assertEqualsCanonicalizing([
            'budgeted-payment-amount' => '100.00',
            'selected-lender-quote-algorithm-slug' => 'nod-asset-angle',
            'actual-required-loan-amount' => '65296.00',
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
            'actual-lender-reference' => 'Sample Reference',
            'other-lender-name' => 'Sample PGATest',
            'actual-total-amount-financed' => '66409.00',
        ], data_get($response, 'loan-details'));
    }

    #[Test]
    public function submitted_date_will_be_lender_submitted_date_when_target_is_lender(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()->appSummary()->targetLender()
            ->create();

        $this->assertTrue($application->target->isLender());

        $keyInformation = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.key-information');

        $this->assertSame('2022-08-19', data_get($keyInformation, 'submitted-date'));
    }
}
