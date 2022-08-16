<?php

namespace Tests\Feature\Services;

use Tests\TenantedTestCase;
use Tests\Concerns\FinancialObjectsManualCalculation;
use Tests\Concerns\FactoryHelpers;
use Illuminate\Foundation\Testing\TestResponse;
use App\Models\Application\Application;

/**
 * @group Services
 */
class ApplicationSummaryServiceTest extends TenantedTestCase
{
    use FinancialObjectsManualCalculation;

    /** @test */
    public function it_can_run_the_application_summary_service()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $people = $application->people()->get()->transform(function ($item, $key) {
            return $item->first_name.' '.$item->last_name;
        });

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonStructure([
                'total-income' => [
                    $people->first(),
                    $people->last(),
                ],
                'total-expenses' => [
                    'general-expense',
                    'financial-expense',
                ],
                'total-surplus',
                'total-liabilities',
                'total-net-position',
            ]);
    }

    /** @test */
    public function it_can_get_the_summary_for_a_consumer_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();
    }

    /** @test */
    public function it_cannot_get_a_summary_for_a_commercial_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'commercial-entity'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(400);
    }

    /** @test */
    public function it_cannot_run_the_service_when_application_id_is_invalid()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => 'test-id-'.$application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertNotFound();

        $this->assertTrue(empty(Application::find('test-id'.$application->id)));
    }

    /** @test */
    public function it_matches_the_total_field_calculation_of_financial_objects()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                $json = $response->json();

                $people = $application->people()->get()->transform(function ($item, $key) {
                    return $item->first_name.' '.$item->last_name;
                });

                $this->assertSame(data_get($this->getTotalIncome(), 'consumer-joint.'.$people->first()), data_get($json, 'total-income.'.$people->first()));
                $this->assertSame(data_get($this->getTotalIncome(), 'consumer-joint.'.$people->last()), data_get($json, 'total-income.'.$people->last()));

                $this->assertSame(data_get($this->getTotalFields(), 'total-expenses.general-expense'), data_get($json, 'total-expenses.general-expense'));
                $this->assertSame(data_get($this->getTotalFields(), 'total-expenses.financial-expense'), data_get($json, 'total-expenses.financial-expense'));

                $expectedTotalAssets = data_get($this->getTotalFields(), 'total-assets');
                $expectedTotalLiabilities = data_get($this->getTotalFields(), 'total-liabilities');
                $expectedTotalNetPosition = ($expectedTotalAssets - $expectedTotalLiabilities);

                $this->assertSame(data_get($this->getTotalFields(), 'total-surplus'), data_get($json, 'total-surplus'));
                $this->assertSame($expectedTotalAssets, data_get($json, 'total-assets'));
                $this->assertSame($expectedTotalLiabilities, data_get($json, 'total-liabilities'));
                $this->assertSame($expectedTotalNetPosition, data_get($json, 'total-net-position'));
            });
    }

    /** @test */
    public function total_income_has_a_maximum_of_two_people()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                
                $expectedTotalIncome = data_get($this->getTotalIncome(), 'consumer-joint');
                
                $this->assertEqualsCanonicalizing(array_keys($expectedTotalIncome), array_keys($response->json('total-income')));
                $this->assertLessThanOrEqual(2, count($response->json('total-income')));
            });
    }

    /** @test */
    public function total_income_returns_a_json_object_contains_income_per_role_related_to_the_application()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {

                $people = $application->getResourceHasPeopleParentParts('incomes', ['people'])
                                      ->mapToGroups(function ($item) {
                                          return [
                                                $item->people()->first()->first_name.' '.$item->people()->first()->last_name => [],
                                            ];
                                      });

                $this->assertEqualsCanonicalizing($people->keys()->toArray(), array_keys($response->json('total-income')));
            });
    }

    /** @test */
    public function total_expenses_contains_general_expense_and_financial_expense()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                
                $this->assertArrayHasKey('total-expenses', $response->json());
                $this->assertArrayHasKey('general-expense', $response->json('total-expenses'));
                $this->assertArrayHasKey('financial-expense', $response->json('total-expenses'));
                
                $this->assertEqualsCanonicalizing(data_get($this->getTotalFields(), 'total-expenses'), $response->json('total-expenses'));
            });
    }

    /** @test */
    public function total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                
                $this->assertSame(data_get($this->getTotalFields(), 'total-expenses.general-expense'), $response->json('total-expenses.general-expense'));
                $this->assertNotSame(data_get($this->getTotalFields(), 'total-expenses.general-expense'), $response->json('total-expenses.financial-expense'));
            });
    }

    /** @test */
    public function it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'with-financial-objects-without-related-kinds'])->create();

        /**
         * Since all financial objects have no related kinds, we expect the return of all total fields (except: total-surplus) are zero.
         */
        $expectedReturn = [
            'total-income' => [
                'Jane Smith' => 0.0
            ],
            'total-expenses' => [
                'general-expense' => 0.0,
                'financial-expense' => 0.0,
            ],
            'total-assets' => 0.0,
            'total-liabilities' => 0.0,
            'total-net-position' => 0.0,
        ];

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application, $expectedReturn) {
                $data = $response->json();

                $this->assertEquals(data_get($application, 'loan.actual_monthly_payments'), data_get($data, 'total-surplus'));
                unset($data['total-surplus']);
                $this->assertEqualsCanonicalizing($expectedReturn, $data);
            });
    }

    /** @test */
    public function total_field_calculation_return_values_should_be_always_numeric()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertContainsOnly('numeric', $response->json('total-income'));
                $this->assertContainsOnly('numeric', $response->json('total-expenses'));
                $this->assertContainsOnly('numeric', array_slice($response->json(), 2));
            });
    }
}
