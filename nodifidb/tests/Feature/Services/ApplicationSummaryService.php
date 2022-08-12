<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\Traits\FinancialObjectsTotalCalculation;
use Illuminate\Foundation\Testing\TestResponse;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class ApplicationSummaryService extends TenantedTestCase
{
    use FinancialObjectsTotalCalculation;

    /** @test */
    public function it_can_run_the_application_summary_service()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

        $people = $application->people()->get()->transform(function ($item, $key) {
            return $item->first_name.' '.$item->last_name.' Income';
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
    public function it_can_summary_a_consumer_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertStringContainsString('Consumer', $application->calculation->application_type);
        $this->assertSame('No', $application->loan->finance_for_business_purposes);
    }

    /** @test */
    public function it_cannot_summary_a_commercial_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('commercial-payg-chattel-mortgage')->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'message' => 'You cannot run this service. Your application must be Consumer Loan.',
            ])
            ->assertStatus(400);

        $this->assertStringContainsString('Commercial', $application->calculation->application_type);
        $this->assertSame('Yes', $application->loan->finance_for_business_purposes);
    }

    /** @test */
    public function it_requires_application_id()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'errors' => ['application-id' => ['The application-id field is required.']],
            ])
            ->assertStatus(422);
    }

    /** @test */
    public function it_cannot_run_the_service_when_application_id_is_invalid()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => 'test-id-'.$application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'errors' => ['application-id' => ['The selected application-id is invalid.']],
            ])
            ->assertStatus(422);

        $this->assertTrue(empty(Application::find('test-id'.$application->id)));
    }

    /** @test */
    public function it_matches_the_total_field_calculation_of_financial_objects()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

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
                    return $item->first_name.' '.$item->last_name.' Income';
                });

                $expectedTotalIncomes = $this->getTotalIncome($application->getResourceHasPeopleParentParts('incomes', ['people']));
                $expectedGeneralExpense = $this->getTotalExpenses($application->expenses()->has('kind')->doesnthave('liabilities')->get());
                $expectedFinancialExpense = $this->getTotalExpenses($application->expenses()->has('kind')
                                                                                            ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                                                                                            ->get());
                $expectedTotalAssets = $this->getTotalAssets($application->assets()->has('kind')->get());
                $expectedTotalLiabilities = $this->getTotalLiabilities($application->liabilities()->has('kind')->get());
                $expectedTotalNetPosition = ($expectedTotalAssets - $expectedTotalLiabilities);

                $this->assertEquals(data_get($expectedTotalIncomes, $people->first()), data_get($json, 'total-income.'.$people->first()));
                $this->assertEquals(data_get($expectedTotalIncomes, $people->last()), data_get($json, 'total-income.'.$people->last()));
                $this->assertEquals($expectedGeneralExpense, data_get($json, 'total-expenses.general-expense'));
                $this->assertEquals($expectedFinancialExpense, data_get($json, 'total-expenses.financial-expense'));
                $this->assertEquals($application->loan->actual_monthly_payments, data_get($json, 'total-surplus'));
                $this->assertEquals($expectedTotalAssets, data_get($json, 'total-assets'));
                $this->assertEquals($expectedTotalLiabilities, data_get($json, 'total-liabilities'));
                $this->assertEquals($expectedTotalNetPosition, data_get($json, 'total-net-position'));
            });
    }

    /** @test */
    public function its_total_income_has_a_maximum_of_two_people()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $response->assertJsonStructure([
                    'total-income',
                ]);

                $this->assertGreaterThan(0, count($response->json('total-income')));
                $this->assertLessThanOrEqual(2, count($response->json('total-income')));
            });
    }

    /** @test */
    public function it_total_income_returns_a_json_object_contains_income_per_role_related_to_the_application()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                $totalIncomeResponse = $response->json('total-income');

                $people = $application->getResourceHasPeopleParentParts('incomes', ['people'])
                                      ->mapToGroups(function ($item, $key) {
                                          return [
                                                $item->people()->first()->first_name.' '.$item->people()->first()->last_name.' Income' => [],
                                            ];
                                      });

                $response->assertJsonStructure([
                    'total-income' => [
                        $people->keys()->first(),
                        $people->keys()->last(),
                    ],
                ]);

                $this->assertEqualsCanonicalizing($people->keys()->toArray(), array_keys($totalIncomeResponse));
            });
    }

    /** @test */
    public function its_total_expenses_contains_general_expense_and_financial_expense()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                $response->assertJsonStructure([
                    'total-expenses' => [
                        'general-expense',
                        'financial-expense',
                    ],
                ]);

                $this->assertEquals($this->getTotalExpenses($application->expenses()->has('kind')->doesnthave('liabilities')->get()), $response->json('total-expenses.general-expense'));
                $this->assertEquals($this->getTotalExpenses($application->expenses()->has('kind')
                                                                                    ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                                                                                    ->get()), $response->json('total-expenses.financial-expense'));
            });
    }

    /** @test */
    public function its_total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                $response->assertJsonStructure([
                    'total-expenses' => [
                        'general-expense',
                    ],
                ]);

                $generalExpenseResponse = $response->json('total-expenses.general-expense');

                $this->assertNotEquals($this->getTotalExpenses($application->expenses()->has('kind')
                                                                                       ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                                                                                       ->get()), $generalExpenseResponse);
                $this->assertNotEquals($this->getTotalExpenses($application->expenses()->has('kind')->get()), $generalExpenseResponse);
                $this->assertEquals($this->getTotalExpenses($application->expenses()->has('kind')->doesnthave('liabilities')->get()), $generalExpenseResponse);
            });
    }

    /** @test */
    public function it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-financial-objects-without-related-kinds')->create();
        
        /**
         * Since all financial objects have no related kinds, we expect the return of all total fields (except: total-surplus) are empty and zero.
         */
        $expectedReturn = [
            'total-income' => [],
            'total-expenses' => [
                'general-expense' => 0,
                'financial-expense' => 0,
            ],
            'total-assets' => 0,
            'total-liabilities' => 0,
            'total-net-position' => 0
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
                
                $response->assertJsonStructure([
                    'total-income' => [],
                    'total-expenses' => [
                        'general-expense',
                        'financial-expense',
                    ],
                    'total-surplus',
                    'total-liabilities',
                    'total-net-position',
                ]);

                $this->assertEquals($application->loan->actual_monthly_payments, data_get($data,'total-surplus'));
                unset($data['total-surplus']);
                $this->assertEqualsCanonicalizing($expectedReturn, $data);
            });
    }
    
    /** @test */
    public function its_return_values_should_be_numeric()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();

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
                $this->assertContainsOnly('numeric', array_slice($response->json(),2));
            });
    }
}
