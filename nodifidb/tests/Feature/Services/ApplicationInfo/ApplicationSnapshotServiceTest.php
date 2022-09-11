<?php

namespace Tests\Feature\Services\ApplicationInfo;

use App\Nodifi\Enum\Kinds\Expense;
use Illuminate\Support\Arr;
use Tests\Concerns\FactoryHelpers;

/**
 * @group ApplicationInfo
 * @group Services
 */
final class ApplicationSnapshotServiceTest extends ApplicationInfoServiceTest
{
    public string $summariseService = 'application-snapshot';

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

        $actualSelection = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.actual-selection');

        $this->assertEqualsCanonicalizing([
            'selected-lender-quote-algorithm-slug' => 'nod-asset-angle',
            'actual-required-loan-amount' => '35000.00',
            'actual-term-months' => 60,
            'actual-monthly-payments' => '29000.00',
            'actual-balloon' => '2000.00',
            'actual-broker-commission-inc-gst' => '1654.00',
            'actual-broker-fee' => '990.00',
            'actual-total-commission' => '2644.00',
        ], $actualSelection);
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
            ->assertOk()
            ->json('data');

        $this->assertEqualsCanonicalizing([
            'primary-applicant' => 'Jane Smith and John Smith',
            'partner-name' => 'Nodifi',
            'application-type' => 'Consumer - Joint',
            'app-loan-type' => 'Consumer Asset',
            'app-submission-type' => 'Full Application',
        ], Arr::except($response, ['partner-selection', 'actual-selection', 'finance-position']));

        $this->assertArrayHasKey('partner-selection', $response);
        $this->assertArrayHasKey('actual-selection', $response);

        $this->assertEqualsCanonicalizing([
            'quoted-lender-selected' => 'nod-asset-angle',
            'quoted-term-months' => 36,
            'quoted-monthly-payments' => '191800.41',
            'quoted-balloon' => '100.00',
            'quoted-broker-commission-inc-gst' => '500.00',
            'quoted-broker-fee' => '452.20',
            'requested-required-loan-amount' => '32000.00',
            'quoted-total-commission' => '952.20',
        ], data_get($response, 'partner-selection'));

        $this->assertEqualsCanonicalizing([
            'selected-lender-quote-algorithm-slug' => 'nod-asset-angle',
            'actual-required-loan-amount' => '35000.00',
            'actual-term-months' => 60,
            'actual-monthly-payments' => '29000.00',
            'actual-balloon' => '2000.00',
            'actual-broker-commission-inc-gst' => '1654.00',
            'actual-broker-fee' => '990.00',
            'actual-total-commission' => '2644.00',
          ], data_get($response, 'actual-selection'));
    }

    /** @test */
    public function it_returns_role_tree_with_included_businesses_people_parts()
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
            ->assertOk()
            ->json('data');

        $this->assertArrayHasKey('role-tree', $response);
        $this->assertArrayHasKey('data', data_get($response, 'role-tree'));
        $this->assertArrayHasKey('included', data_get($response, 'role-tree'));

        $data = data_get($response, 'role-tree.data');
        
        $this->assertSame('applications', data_get($data, 'type'));
        $this->assertSame($application->guid, data_get($data, 'attributes.guid'));
        
        $relationships = data_get($data, 'relationships');
        
        $this->assertEqualsCanonicalizing([
            'businesses',
            'loan',
            'people'
        ], array_keys($relationships));
        
        $this->assertEquals(1, count(data_get($relationships, 'businesses.data')));
        $this->assertEquals(3, count(data_get($relationships, 'people.data')));
        
        $this->assertEquals(4, count($application->parts));
        
        $this->assertEquals(8, count(data_get($response, 'role-tree.included')));
    }

    /** @test */
    public function role_tree_has_no_businesses_relationship_when_the_application_type_is_commercial_sole_trader()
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
            ->assertOk()
            ->json('data');

        $included = data_get($response, 'role-tree.included.0');

        $this->assertSame('people', data_get($included, 'type'));
        $this->assertSame('Jane', data_get($included, 'attributes.first_name'));
        $this->assertSame('Smith', data_get($included, 'attributes.last_name'));

        $relationships = data_get($response, 'role-tree.data.relationships');
        
        $this->assertEquals(1, count(data_get($relationships, 'people.data')));
        $this->assertEmpty(data_get($relationships, 'businesses.data'));

    }

    /** @test */
    public function ensures_the_primary_applicant_sets_correctly_without_calculations_record()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-individual', 'app-summary')
            ->create();

        $application->calculation->forceFill([
            'application_name' => null,
        ])->save();

        $this->assertNull($application->calculation->application_name);

        $primaryApplicant = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.primary-applicant');

        $this->assertSame('Jane Smith', $primaryApplicant);
    }
}
