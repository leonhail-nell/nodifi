<?php

namespace Tests\Feature\Services\SummariseApplication;

use App\Nodifi\Enum\Kinds\Expense;
use Illuminate\Support\Arr;
use Tests\Concerns\FactoryHelpers;

/**
 * @group SummariseApplication
 * @group Services
 */
final class ApplicationSnapshotServiceTest extends SummariseApplicationTest
{
    public string $summariseService = 'application-snapshot';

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
                'primary-applicant',
                'partner-name',
                'application-type',
                'app-loan-type',
                'app-submission-type',
                'partner-selection' => [
                    'quoted-lender-selected',
                    'quoted-term-months',
                    'quoted-monthly-payments',
                    'quoted-balloon',
                    'quoted-broker-commission-inc-gst',
                    'quoted-broker-fee',
                    'requested-required-loan-amount',
                    'quoted-total-commission',
                ],
                'actual-selection' => [
                    'loans-id',
                    'selected-lender-logo',
                    'actual-required-loan-amount',
                    'actual-term-months',
                    'actual-monthly-payments',
                    'actual-balloon',
                    'actual-broker-commission-inc-gst',
                    'actual-broker-fee',
                    'actual-total-commission',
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
                'primary-applicant',
                'partner-name',
                'application-type',
                'app-loan-type',
                'app-submission-type',
                'partner-selection' => [
                    'quoted-lender-selected',
                    'quoted-term-months',
                    'quoted-monthly-payments',
                    'quoted-balloon',
                    'quoted-broker-commission-inc-gst',
                    'quoted-broker-fee',
                    'requested-required-loan-amount',
                    'quoted-total-commission',
                ],
                'actual-selection' => [
                    'loans-id',
                    'selected-lender-logo',
                    'actual-required-loan-amount',
                    'actual-term-months',
                    'actual-monthly-payments',
                    'actual-balloon',
                    'actual-broker-commission-inc-gst',
                    'actual-broker-fee',
                    'actual-total-commission',
                ],
                'role-tree',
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
            'selected-lender-logo' => 'lender-logo-angle',
            'actual-required-loan-amount' => '35000.00',
            'actual-term-months' => 60,
            'actual-monthly-payments' => '29000.00',
            'actual-balloon' => '2000.00',
            'actual-broker-commission-inc-gst' => '1654.00',
            'actual-broker-fee' => '990.00',
            'actual-total-commission' => '2644.00',
        ], $response->json('actual-selection'));
    }

    /** @test */
    public function it_returns_other_application_info_partner_selection_and_actual_selection_with_matched_data()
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

        $this->assertEqualsCanonicalizing([
            'primary-applicant' => 'Jane Smith and John Smith',
            'partner-name' => 'Nodifi',
            'application-type' => 'Consumer - Joint',
            'app-loan-type' => 'Consumer Asset',
            'app-submission-type' => 'Full Application',
        ], Arr::except($response->json(), ['partner-selection', 'actual-selection', 'finance-position']));

        $this->assertArrayHasKey('partner-selection', $response->json());
        $this->assertArrayHasKey('actual-selection', $response->json());

        $this->assertEqualsCanonicalizing([
            'quoted-lender-selected' => 'nod-asset-angle',
            'quoted-term-months' => 36,
            'quoted-monthly-payments' => '191800.41',
            'quoted-balloon' => '100.00',
            'quoted-broker-commission-inc-gst' => '500.00',
            'quoted-broker-fee' => '452.20',
            'requested-required-loan-amount' => '32000.00',
            'quoted-total-commission' => '952.20',
        ], $response->json('partner-selection'));

        $this->assertEqualsCanonicalizing([
            'loans-id' => data_get($application, 'loan.id'),
            'selected-lender-logo' => 'lender-logo-angle',
            'actual-required-loan-amount' => '35000.00',
            'actual-term-months' => 60,
            'actual-monthly-payments' => '29000.00',
            'actual-balloon' => '2000.00',
            'actual-broker-commission-inc-gst' => '1654.00',
            'actual-broker-fee' => '990.00',
            'actual-total-commission' => '2644.00',
          ], $response->json('actual-selection'));
    }

    /** @test */
    public function it_returns_role_tree_businesses_with_included_parent_parts_and_child_parts_relationships()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'commercial-entity', 'app-summary')
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertArrayHasKey('role-tree', $response->json());
        $this->assertArrayHasKey('data', $response->json('role-tree'));
        $this->assertArrayHasKey('included', $response->json('role-tree'));

        $this->assertEquals(1, count($response->json('role-tree.data')));

        $data = $response->json('role-tree.data.0');

        $this->assertSame('businesses', data_get($data, 'type'));
        $this->assertSame('Vianca`s Corporation', data_get($data, 'attributes.business_legal_name'));
        $this->assertEquals(3, count(data_get($data, 'relationships')));

        $relationships = Arr::collapse(data_get($data, 'relationships'));

        $parentParts = data_get($relationships, 'parent-parts.data');
        $childParts = data_get($relationships, 'child-parts.data');

        $this->assertEquals(1, count($parentParts));
        $this->assertEquals(3, count($childParts));

        $this->assertEquals(4, count($response->json('role-tree.included')));
    }

    /** @test */
    public function role_tree_has_people_with_included_parent_parts_when_the_application_type_is_commercial_sole_trader()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'commercial-sole-trader', 'app-summary')
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $data = $response->json('role-tree.data.0');

        $this->assertSame('people', data_get($data, 'type'));
        $this->assertSame('Jane', data_get($data, 'attributes.first_name'));
        $this->assertSame('Smith', data_get($data, 'attributes.last_name'));
        $this->assertEquals(2, count(data_get($data, 'relationships')));

        $relationships = Arr::collapse(data_get($data, 'relationships'));

        $this->assertEquals(1, count(data_get($relationships, 'parent-parts.data')));
        $this->assertEmpty(data_get($relationships, 'child-parts'));

        $this->assertEquals(1, count($response->json('role-tree.included')));
    }

    /** @test */
    public function it_can_summarise_without_role_tree_for_a_consumer_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint', 'app-summary')
            ->create();

        $roleTree = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('role-tree');

        $this->assertEmpty($roleTree);
    }
}
