<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class OtherSubmitServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_run_the_other_submit_service()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create();

        $data = [
            'data' => [
                'application' => $application->guid,
                'name'        => 'Test Lender',
                'reference'   => 'A-01234567'
            ]
        ];

        $this->postJson(
            'api/v1/run/other-submit',
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        )->assertOk()
        ->assertJsonFragment([
            'message' => 'Successful Service call.'
        ]);
    }

    /** @test */
    public function it_should_have_updated_loan_details()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create();

        $data = [
            'data' => [
                'application' => $application->guid,
                'name'        => 'Test Lender',
                'reference'   => 'A-01234567'
            ]
        ];

        $this->postJson(
            'api/v1/run/other-submit',
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        );

        $this->assertDatabaseHas((new Loan())->getTable(), [
            'application_id' => $application->getKey(),
            'other_lender_name' => data_get($data, 'data.name'),
            'actual_lender_reference' => data_get($data, 'data.reference')
        ]);
    }

    /** @test */
    public function it_should_have_updated_application_details()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create();

        $data = [
            'data' => [
                'application' => $application->guid,
                'name'        => 'Test Lender',
                'reference'   => 'A-01234567'
            ]
        ];

        $this->postJson(
            'api/v1/run/other-submit',
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        );

        $this->assertDatabaseHas((new Application())->getTable(), [
            'guid' => data_get($data, 'data.application'),
            'target' => 'Other',
            'status' => 'Submitted',
            'stage' => 'Submitted to Lender',
            'submitted_to_lender_date' => now()->toDateString()
        ]);
    }

    /** @test */
    public function it_should_not_allow_assister_application_target()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create([
            'target' => 'Assister'
        ]);

        $data = [
            'data' => [
                'application' => $application->guid,
                'name'        => 'Test Lender',
                'reference'   => 'A-01234567'
            ]
        ];

        $this->postJson(
            'api/v1/run/other-submit',
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        )->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonFragment([
            'message' => "Can not change target from 'Assister' to 'Other'"
        ]);
    }

    /**
     * @test
     * @dataProvider requiredFieldsProvider
     */
    public function it_should_validate_required_fields(string $field)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create();

        $data = [
            'data' => [
                'application' => $application->guid,
                'name'        => 'Test Lender',
                'reference'   => 'A-01234567'
            ]
        ];

        Arr::pull($data, "data.{$field}");

        $x = $this->postJson(
            'api/v1/run/other-submit',
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        )->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonFragment([
            'errors' => [
                $field => ["The {$field} field is required."]
            ]
        ]);
    }

    public function requiredFieldsProvider(): iterable
    {
        yield 'Application GUID' => ['application'];
        yield 'Name' => ['name'];
    }
}