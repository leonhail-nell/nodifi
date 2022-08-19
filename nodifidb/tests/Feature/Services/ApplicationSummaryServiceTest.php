<?php

namespace Tests\Feature\Services;

use Illuminate\Foundation\Testing\TestResponse;
use Illuminate\Support\Arr;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class ApplicationSummaryServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_run_the_application_summary_service()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonStructure([
                'total-income' => [
                    'Jane Smith',
                    'John Smith',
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
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonStructure([
                'total-income' => [
                    'Jane Smith',
                    'John Smith',
                ],
                'total-expenses' => [
                    'general-expense',
                    'financial-expense',
                ],
                'total-surplus',
                'total-assets',
                'total-liabilities',
                'total-net-position',
            ]);
    }

    /** @test */
    public function it_cannot_get_a_summary_for_a_commercial_loan_app()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'commercial-entity')
            ->create();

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
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => 'test-id-'.$application->id,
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

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                $this->assertSame(12611.5, $response->json('total-income.Jane Smith'));
                $this->assertSame(66932.5, $response->json('total-income.John Smith'));

                $this->assertSame(6860, $response->json('total-expenses.general-expense'));
                $this->assertSame(13000, $response->json('total-expenses.financial-expense'));

                $this->assertSame(29000, $response->json('total-surplus'));
                $this->assertSame(182098, $response->json('total-assets'));
                $this->assertSame(109000, $response->json('total-liabilities'));
                $this->assertSame(73098, $response->json('total-net-position'));
            });
    }

    /** @test */
    public function total_income_has_a_maximum_of_two_people()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $application->people()->save(FactoryHelpers::factory('people')->make());

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertSame(2, count($response->json('total-income')));
            });
    }

    /** @test */
    public function total_income_returns_a_json_object_contains_income_per_role_related_to_the_application()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertEqualsCanonicalizing(
                    ['Jane Smith', 'John Smith'],
                    array_keys($response->json('total-income'))
                );
            });
    }

    /** @test */
    public function total_expenses_contains_general_expense_and_financial_expense()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertArrayHasKey('total-expenses', $response->json());
                $this->assertArrayHasKey('general-expense', $response->json('total-expenses'));
                $this->assertArrayHasKey('financial-expense', $response->json('total-expenses'));

                $this->assertEqualsCanonicalizing([
                    'general-expense'   => 6860,
                    'financial-expense' => 13000,
                ], $response->json('total-expenses'));
            });
    }

    /** @test */
    public function total_expenses_general_expenses_does_not_contain_expenses_with_related_liabilities()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertSame(6860, $response->json('total-expenses.general-expense'));
                $this->assertNotSame(6860, $response->json('total-expenses.financial-expense'));
            });
    }

    /** @test */
    public function it_does_not_include_in_the_total_if_the_financial_object_has_no_related_kind()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'with-financial-objects-without-related-kinds')
            ->create();

        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertEquals(29000, $response->json('total-surplus'));

                // Since all financial objects have no related kinds, we expect the
                // return of total fields - except for total-surplus - to be zero.
                $this->assertEqualsCanonicalizing([
                    'total-income' => [
                        'Jane Smith' => 0.0,
                    ],
                    'total-expenses' => [
                        'general-expense' => 0.0,
                        'financial-expense' => 0.0,
                    ],
                    'total-assets' => 0.0,
                    'total-liabilities' => 0.0,
                    'total-net-position' => 0.0,
                ], Arr::except($response->json(), 'total-surplus'));
            });
    }

    /** @test */
    public function total_field_calculation_return_values_should_be_always_numeric()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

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

    /** @test */
    public function total_expense_excluded_daily_frequency_expenses()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('grouped', 'consumer-joint')
            ->create();

        $application->expenses()->save(FactoryHelpers::factory('expenses')
                                ->state('fuel-card-daily-frequency')
                                ->make());
        $this
            ->postJson(route('run-service', 'application-summary'), [
                'data' => [
                    'application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                $this->assertSame(6860, $response->json('total-expenses.general-expense'));
                $this->assertSame(13000, $response->json('total-expenses.financial-expense'));
            });
    }
}
