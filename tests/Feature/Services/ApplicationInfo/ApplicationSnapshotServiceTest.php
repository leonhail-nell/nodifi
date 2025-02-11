<?php

namespace Tests\Feature\Services\ApplicationInfo;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Expense;
use Illuminate\Support\Arr;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[Group('ApplicationInfo')]
#[Group('Services')]
final class ApplicationSnapshotServiceTest extends ApplicationInfoService
{
    public string $summariseService = 'application-snapshot';

    public static function commercialIndividualAppTypeProvider()
    {
        return [
            'PAYG Chattel Mortgage' => ['2-5'],
            'Sole Trader' => ['2-6'],
        ];
    }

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
        $application = Application::factory()->grouped()->consumerJoint()->appSummary()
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
            'actual-required-loan-amount' => '65296.00',
            'actual-term-months' => 60,
            'actual-monthly-payments' => '29000.00',
            'actual-balloon' => '2000.00',
            'actual-broker-commission-inc-gst' => '1654.00',
            'actual-broker-fee' => '990.00',
            'actual-lender-quote-algorithm-slug' => 'nod-asset-angle',
            'actual-total-commission' => '2644.00',
        ], $actualSelection);
    }

    #[Test]
    public function it_returns_other_application_info_partner_selection_and_actual_selection_with_matched_data(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()->appSummary()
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
            'actual-required-loan-amount' => '65296.00',
            'actual-term-months' => 60,
            'actual-monthly-payments' => '29000.00',
            'actual-balloon' => '2000.00',
            'actual-broker-commission-inc-gst' => '1654.00',
            'actual-broker-fee' => '990.00',
            'actual-lender-quote-algorithm-slug' => 'nod-asset-angle',
            'actual-total-commission' => '2644.00',
        ], data_get($response, 'actual-selection'));
    }

    #[Test]
    public function it_returns_role_tree_with_included_businesses_people_parts(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->commercialEntity()->appSummary()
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
            'people',
        ], array_keys($relationships));

        $this->assertEquals(1, count(data_get($relationships, 'businesses.data')));
        $this->assertEquals(3, count(data_get($relationships, 'people.data')));

        $this->assertEquals(4, count($application->parts));

        $this->assertEquals(8, count(data_get($response, 'role-tree.included')));
    }

    #[DataProvider('commercialIndividualAppTypeProvider')]
    #[Test]
    public function role_tree_is_not_available_and_finance_position_is_available(?string $kind): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->commercialIndividual()->appSummary()
            ->create();

        $application->loan()->update([
            'kind_id' => $kind,
        ]);

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $this->assertEmpty(data_get($response, 'role-tree'));
        $this->assertNotEmpty(data_get($response, 'finance-position'));
    }

    #[Test]
    public function ensures_the_primary_applicant_sets_correctly_without_calculations_record(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerIndividual()->appSummary()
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

    #[Test]
    public function it_displays_correctly_the_primary_applicant_when_its_deleted_on_parts(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()
            ->grouped()
            ->consumerJoint()
            ->appSummary()
            ->create();

        $application->parts->firstWhere('priority', 2)->delete();

        $this->assertSame(1, $application->refresh()->parts->count());

        $people = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.finance-position.servicing.total-income');

        $this->assertSame(1, count($people));
    }
}
