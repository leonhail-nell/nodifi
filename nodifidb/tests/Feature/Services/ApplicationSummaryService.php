<?php

namespace Tests\Feature\Services;

use Tests\TenantedTestCase;
use Tests\Concerns\FactoryHelpers;
use Illuminate\Foundation\Testing\TestResponse;
use App\Traits\FinancialObjectsTotalCalculation;
use App\Models\Application\Application;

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
        
        $people = $application->people()->get();
        
        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonStructure([
                'total-income' => [
                    $people[0]->first_name.' '.$people[0]->last_name.' Income',
                    $people[1]->first_name.' '.$people[1]->last_name.' Income'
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
                    'application-id' => $application->id
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();
        
        $this->assertSame($application->calculation->application_type, 'Consumer - Joint');
        $this->assertSame($application->loan->finance_for_business_purposes, 'No');
    }
    
    /** @test */
    public function it_cannot_summary_a_commercial_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('commercial-payg-chattel-mortgage')->create();
        
        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'message' => 'You cannot run this service. Your application must be Consumer Loan.',
            ])
            ->assertStatus(400);
        
        $this->assertSame($application->loan->finance_for_business_purposes,'Yes');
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
                    'application-id' => 'test-id-'.$application->id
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
                    'application-id' => $application->id
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application){
                
                $json = $response->json();
                
                $people = $application->people()->get()->transform(function ($item, $key){
                    return $item->first_name.' '.$item->last_name.' Income';
                });
                
                $totalIncomes = $this->getTotalIncome($application->getResourceHasPeopleParentParts('incomes', ['people']));
                
                $this->assertEquals(data_get($json,'total-income.'.$people->first()), data_get($totalIncomes, $people->first()));
                $this->assertEquals(data_get($json,'total-income.'.$people->last()), data_get($totalIncomes, $people->last()));
                
                $this->assertEquals(data_get($json,'total-expenses.general-expense'), $this->getTotalExpenses($application->expenses()->doesnthave('liabilities')->get()));
                $this->assertEquals(data_get($json,'total-expenses.financial-expense'), $this->getTotalExpenses($application->expenses()->has('liabilities')->get()));
                
                $totalAssets = $this->getTotalAssets($application->assets);
                $totalLiabilities = $this->getTotalLiabilities($application->liabilities);
                
                $this->assertEquals(data_get($json,'total-assets'), $totalAssets);
                $this->assertEquals(data_get($json,'total-liabilities'), $totalLiabilities);
                $this->assertEquals(data_get($json,'total-net-position'), ($totalAssets - $totalLiabilities));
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
                    'application-id' => $application->id
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response){
                
                $response->assertJsonStructure([
                    'total-income'
                ]);
                
                $this->assertEquals(count($response->json('total-income')), 2);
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
                    'application-id' => $application->id
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application){
                
                $totalIncomeResponse = $response->json('total-income');
                
                $people = $application->getResourceHasPeopleParentParts('incomes',['people'])
                                      ->mapToGroups(function ($item, $key){
                                            return [
                                                $item->people()->first()->first_name.' '.$item->people()->first()->last_name.' Income' => []
                                            ];
                                       });
                
                foreach ($totalIncomeResponse as $personResponse => $value) {
                    
                    $this->assertSame($personResponse, $people->search(function($item, $key) use ($personResponse){
                        return $key === $personResponse;
                    }));
                    
                }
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
                    'application-id' => $application->id
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application){
                $response->assertJsonStructure([
                    'total-expenses' => [
                        'general-expense',
                        'financial-expense',
                    ],
                ]);
                
                $this->assertEquals($response->json('total-expenses.general-expense'), $this->getTotalExpenses($application->expenses()->doesnthave('liabilities')->get()));
                $this->assertEquals($response->json('total-expenses.financial-expense'), $this->getTotalExpenses($application->expenses()->has('liabilities')->get()));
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
                    'application-id' => $application->id
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application){
                $response->assertJsonStructure([
                    'total-expenses' => [
                        'general-expense'
                    ],
                ]);
                
                $generalExpenseResponse = $response->json('total-expenses.general-expense');
                
                $this->assertNotEquals($generalExpenseResponse, $this->getTotalExpenses($application->expenses()->has('liabilities')->get()));
                $this->assertNotEquals($generalExpenseResponse, $this->getTotalExpenses($application->expenses));
                $this->assertEquals($generalExpenseResponse, $this->getTotalExpenses($application->expenses()->doesnthave('liabilities')->get()));
            });
    }
    
}
