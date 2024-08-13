<?php

namespace Tests\Feature\Services\ApplicationInfo;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use Illuminate\Support\Arr;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

abstract class ApplicationInfoService extends TenantedTestCase
{
    use MocksSnowflakes;

    public string $summariseService;

    public array $expectedResultStructure = [];

    /** @test */
    abstract public function it_handles_invalid_monthly_frequency();

    /** @test */
    public function it_cannot_run_the_service_when_application_id_is_invalid(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()
            ->create();

        $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => 'test-id-'.$application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertNotFound();
    }

    /** @test */
    public function it_matches_the_total_field_calculation_of_financial_objects(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $servicing = data_get($response, 'finance-position.servicing');
        $assetPosition = data_get($response, 'finance-position.asset-position');

        $this->assertSame('119708.50', data_get($servicing, 'total-income.Jane Smith'));
        $this->assertSame('66932.50', data_get($servicing, 'total-income.John Smith'));

        $this->assertSame('6860.00', data_get($servicing, 'total-expenses.general-expense'));
        $this->assertSame('13000.00', data_get($servicing, 'total-expenses.financial-expense'));

        $this->assertSame('29000.00', data_get($servicing, 'commitment'));
        $this->assertSame('137781.00', data_get($servicing, 'total-surplus'));

        $this->assertSame('182098.00', data_get($assetPosition, 'total-assets'));
        $this->assertSame('109000.00', data_get($assetPosition, 'total-liabilities'));
        $this->assertSame('73098.00', data_get($assetPosition, 'total-net-position'));
    }

    /** @test */
    public function total_income_has_a_maximum_of_two_people(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()
            ->create();

        $application->people()->save(Person::factory()->make());

        $this->assertSame(3, $application->people()->count());

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $this->assertSame(2, count(data_get($response, 'finance-position.servicing.total-income')));
    }

    /** @test */
    public function total_income_returns_a_json_object_contains_income_per_role_related_to_the_application(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $this->assertEqualsCanonicalizing(
            ['Jane Smith', 'John Smith'],
            array_keys(data_get($response, 'finance-position.servicing.total-income'))
        );
    }

    /** @test */
    public function total_expenses_contains_general_expense_and_financial_expense(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $totalExpenses = data_get($response, 'finance-position.servicing.total-expenses');

        $this->assertArrayHasKey('total-expenses', data_get($response, 'finance-position.servicing'));
        $this->assertArrayHasKey('general-expense', $totalExpenses);
        $this->assertArrayHasKey('financial-expense', $totalExpenses);

        $this->assertEqualsCanonicalizing([
            'general-expense' => '6860.00',
            'financial-expense' => '13000.00',
        ], $totalExpenses);
    }

    /** @test */
    public function total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $totalExpenses = data_get($response, 'finance-position.servicing.total-expenses');

        $this->assertSame('6860.00', data_get($totalExpenses, 'general-expense'));
        $this->assertNotSame('6860.00', data_get($totalExpenses, 'financial-expense'));
    }

    /** @test */
    public function it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->withFinancialObjectsWithoutRelatedKinds()
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $servicing = data_get($response, 'finance-position.servicing');
        $assetPosition = data_get($response, 'finance-position.asset-position');

        $this->assertEquals('29000.00', data_get($servicing, 'commitment'));
        $this->assertEquals('-29000.00', data_get($servicing, 'total-surplus'));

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
        ], Arr::except($servicing, ['commitment', 'total-surplus']));

        $this->assertEqualsCanonicalizing([
            'total-assets' => '0.00',
            'total-liabilities' => '0.00',
            'total-net-position' => '0.00',
        ], $assetPosition);
    }

    /** @test */
    public function total_finance_position_return_values_should_be_always_string_with_2_decimal_places(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()
            ->create();

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $servicing = data_get($response, 'finance-position.servicing');
        $assetPosition = data_get($response, 'finance-position.asset-position');

        $this->assertContainsOnly('string', data_get($servicing, 'total-income'));
        $this->assertDecimalLength(data_get($servicing, 'total-income.Jane Smith'), 2);
        $this->assertDecimalLength(data_get($servicing, 'total-income.John Smith'), 2);

        $this->assertContainsOnly('string', data_get($servicing, 'total-expenses'));
        $this->assertDecimalLength(data_get($servicing, 'total-expenses.general-expense'), 2);
        $this->assertDecimalLength(data_get($servicing, 'total-expenses.financial-expense'), 2);

        $this->assertDecimalLength(data_get($servicing, 'commitment'), 2);
        $this->assertContainsOnly('string', array_slice($servicing, 2));
        $this->assertDecimalLength(data_get($servicing, 'total-surplus'), 2);
        $this->assertContainsOnly('string', array_slice($servicing, 2));

        $this->assertContainsOnly('string', $assetPosition);
        $this->assertDecimalLength(data_get($assetPosition, 'total-assets'), 2);
        $this->assertDecimalLength(data_get($assetPosition, 'total-liabilities'), 2);
        $this->assertDecimalLength(data_get($assetPosition, 'total-net-position'), 2);
    }

    /** @test */
    public function total_expense_excluded_daily_frequency_expenses(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->grouped()->consumerJoint()
            ->create();

        $application->expenses()->save(
            Expense::factory()->fuelCardDailyFrequency()->make()
        );

        $response = $this
            ->postJson(route('run-service', $this->summariseService), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data');

        $totalExpenses = data_get($response, 'finance-position.servicing.total-expenses');

        $this->assertSame('6860.00', data_get($totalExpenses, 'general-expense'));
        $this->assertSame('13000.00', data_get($totalExpenses, 'financial-expense'));
    }

    private function assertDecimalLength(string $value, int $length)
    {
        $value = strlen(substr(strrchr($value, '.'), 1));
        $this->assertSame($length, $value);
    }
}
