<?php

namespace Tests\Feature\Api\Resources\Fam;

use App\Models\Application\Application;
use App\Models\Application\Income;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class IncomeResourceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_create_an_income_resource(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('incomes')
            ->doCreate([
                'type' => 'incomes',
                'attributes' => [
                    'abn' => '85661663681',
                    'additional-notes' => 'Test Income 2',
                    'benefit-amount' => '123.45',
                    'bonus-monthly-net' => '123.67',
                    'business-name' => 'Income Business Name',
                    'commission-monthly-net' => '0.10',
                    'contact-person-direct-mobile' => '61412345678',
                    'depreciation' => '456.56',
                    'employer-name' => 'Employer Name',
                    'employment-contact-person' => 'John Smith',
                    'employment-job-status' => 'Full-Time',
                    'employment-on-probation' => 'No',
                    'gross-annual-income' => '72000',
                    'income-additional-comments' => 'Plus Super',
                    'income-period' => 'Fortnightly',
                    'investment-income' => '266.88',
                    'job-title' => 'API Tester',
                    'nature-of-business' => 'Nature',
                    'net-income' => '50000',
                    'net-monthly-amount' => '7000',
                    'income-situation' => 'Previous',
                    'net-standard-pay' => '5000',
                    'no-income-reason' => 'Student',
                    'other-benefit-description' => 'Other benefit.',
                    'overtime-pay-monthly-net' => '1000',
                    'profit-before-tax-annual' => '25000',
                    'reporting-period' => 'Previous FY',
                    'revenue' => '80000',
                    'same-industry' => 'Yes',
                    'self-employed-date-registered-abn' => '2020-01-29',
                    'self-employed-date-registered-gst' => '2020-01-20',
                    'self-employed-gst-registered' => 'Yes',
                    'work-allowance-net-monthly' => '123.45',
                    'primary-income-split' => 100,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus(201)
            ->assertJsonSchema('schemas/income.show.json');
    }

    /** @test */
    public function it_can_update_income_resource(): void
    {
        $income = Income::factory()->withApplication()->create();

        $this
            ->withResourceType('incomes')
            ->doUpdate([
                'type' => 'incomes',
                'id' => (string) $income->getKey(),
                'attributes' => [
                    'abn' => '85661663681',
                    'additional-notes' => 'Test Income 2',
                    'benefit-amount' => '123.45',
                    'bonus-monthly-net' => '123.67',
                    'business-name' => 'Income Business Name',
                    'commission-monthly-net' => '0.10',
                    'contact-person-direct-mobile' => '61412345678',
                    'depreciation' => '456.56',
                    'employer-name' => 'Employer Name',
                    'employment-contact-person' => 'John Smith',
                    'employment-job-status' => 'Full-Time',
                    'employment-on-probation' => 'No',
                    'gross-annual-income' => '72000',
                    'income-additional-comments' => 'Plus Super',
                    'income-period' => 'Fortnightly',
                    'investment-income' => '266.88',
                    'job-title' => 'API Tester',
                    'nature-of-business' => 'Nature',
                    'net-income' => '50000',
                    'net-monthly-amount' => '7000',
                    'income-situation' => 'Previous',
                    'net-standard-pay' => '5000',
                    'no-income-reason' => 'Student',
                    'other-benefit-description' => 'Other benefit.',
                    'overtime-pay-monthly-net' => '1000',
                    'profit-before-tax-annual' => '25000',
                    'reporting-period' => 'Previous FY',
                    'revenue' => '80000',
                    'same-industry' => 'Yes',
                    'self-employed-date-registered-abn' => '2020-01-29',
                    'self-employed-date-registered-gst' => '2020-01-20',
                    'self-employed-gst-registered' => 'Yes',
                    'work-allowance-net-monthly' => '123.45',
                ],
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/income.show.json');
    }

    /** @test */
    public function it_can_delete_any_income(): void
    {
        $income = Income::factory()->withApplication()->create();

        $this
            ->withResourceType('incomes')
            ->doDelete($income->getKey())
            ->assertStatus(204);
    }

    /** @test */
    public function it_accepts_abn_null_values(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()->create();

        $this
            ->withResourceType('incomes')
            ->doCreate([
                'type' => 'incomes',
                'attributes' => [
                    'abn' => null,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])->assertStatus(Response::HTTP_CREATED);
    }
}
