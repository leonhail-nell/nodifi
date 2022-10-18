<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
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

        $this
            ->postJson(route('run-service', 'other-submit'), [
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

        $this
            ->postJson(route('run-service', 'other-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'name'        => 'Test Lender',
                    'reference'   => 'A-01234567',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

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

        $this
            ->postJson(route('run-service', 'other-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'name'        => 'Test Lender',
                    'reference'   => 'A-01234567',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        tap($application->refresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::other(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submittedToLender(), $application->stage);

            $this->assertTrue($application->submitted_to_lender_date->is('2022-09-15'));
        });
    }

    /** @test */
    public function it_should_not_allow_overwrite_of_assister_application_target()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create([
            'target' => ApplicationTarget::assister(),
        ]);

        $this
            ->postJson(route('run-service', 'other-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'name'        => 'Test Lender',
                    'reference'   => 'A-01234567',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors('application');
    }

    /** @test */
    public function it_should_allow_overwrite_of_lender_application_target()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create([
            'target' => ApplicationTarget::lender(),
        ]);

        $this
            ->postJson(route('run-service', 'other-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'name'        => 'Test Lender',
                    'reference'   => 'A-01234567',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(Response::HTTP_OK);

        EnumAssertions::assertSameEnum(ApplicationTarget::other(), $application->refresh()->target);
    }

    /**
     * @test
     * @dataProvider requiredFieldsProvider
     */
    public function it_should_validate_required_fields(string $field)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create();

        $this
            ->postJson(route('run-service', 'other-submit'), [
                'data' => Arr::except([
                    'application' => $application->guid,
                    'name'        => 'Test Lender',
                    'reference'   => 'A-01234567',
                ], $field),
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors($field);
    }

    /** @test */
    public function it_should_validate_the_application_ownership_of_the_user()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states(['owned', 'with-loan'])->create();

        $this
            ->postJson(route('run-service', 'other-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'name' => 'Test Lender',
                    'reference' => 'A-01234567',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();
    }

    public function requiredFieldsProvider(): iterable
    {
        yield 'Application GUID' => ['application'];
        yield 'Name' => ['name'];
    }
}
