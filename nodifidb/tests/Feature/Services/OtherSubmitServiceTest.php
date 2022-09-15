<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\User;
use Carbon\Carbon;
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

        $this->postJson(route('run-service', 'other-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'name' => 'Test Lender',
                    'reference' => 'A-01234567',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();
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
            route('run-service', 'other-submit'),
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        );

        tap($application->refresh()->loan, function (Loan $loan) {
            $this->assertSame('Test Lender', $loan->other_lender_name);
            $this->assertSame('A-01234567', $loan->actual_lender_reference);
        });
    }

    /** @test */
    public function it_should_have_updated_application_details()
    {
        Carbon::setTestNow('2022-09-15');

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
            route('run-service', 'other-submit'),
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        );

        tap($application->refresh(), function (Application $application) {
            $this->assertTrue(optional($application->target)->isOther());
            $this->assertTrue(optional($application->status)->isSubmitted());
            $this->assertTrue(optional($application->stage)->isSubmittedToLender());
            $this->assertSame('2022-09-15', $application->submitted_to_lender_date->toDateString());
        });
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
            route('run-service', 'other-submit'),
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        )->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['application']);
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

        $this->postJson(
            route('run-service', 'other-submit'),
            $data,
            $this->authenticateAs($this->resolveActor('admin'))
        )->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors([$field]);
    }

    public function requiredFieldsProvider(): iterable
    {
        yield 'Application GUID' => ['application'];
        yield 'Name' => ['name'];
    }

    /** @test */
    public function it_should_validate_the_application_ownership_of_the_user()
    {
        $user        = FactoryHelpers::factory('users')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create([
            'owner_user_id' => $user->getKey()
        ]);

        $this->postJson(route('run-service', 'other-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'name' => 'Test Lender',
                    'reference' => 'A-01234567',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_FORBIDDEN);
    }
}