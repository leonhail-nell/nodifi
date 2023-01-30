<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class IncomeTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_list_income_resource()
    {
        FactoryHelpers::factory('incomes')->times(20)->create();

        $this
            ->withResourceType('incomes')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/income.index.json');
    }

    /** @test */
    public function it_can_show_income_resource()
    {
        /** @var \App\Models\Application\Income */
        $income = FactoryHelpers::factory('incomes')->create();

        $this
            ->withResourceType('incomes')
            ->doRead($income->getKey())
            ->assertOk()
            ->assertFetchedOne($income)
            ->assertJsonSchema('schemas/income.show.json');
    }

    /**
     * @test
     *
     * @dataProvider employmentJobStatusDataProvider
     */
    public function it_sets_valid_employment_job_status_enum_values(?string $employmentJobStatus)
    {
        /** @var \App\Models\Application\Income */
        $income = FactoryHelpers::factory('incomes')->state('with-application')->create([
            'employment_job_status' => $employmentJobStatus,
        ]);

        $this
            ->withResourceType('incomes')
            ->doRead($income->getKey())
            ->assertOk()
            ->assertFetchedOne($income)
            ->assertJsonSchema('schemas/income.show.json');
    }

    /**
     * @test
     *
     * @dataProvider employmentOnProbationDataProvider
     */
    public function it_sets_valid_employment_on_probation_enum_values(?string $employmentOnProbation)
    {
        /** @var \App\Models\Application\Income */
        $income = FactoryHelpers::factory('incomes')->state('with-application')->create([
            'employment_on_probation' => $employmentOnProbation,
        ]);

        $this
            ->withResourceType('incomes')
            ->doRead($income->getKey())
            ->assertOk()
            ->assertFetchedOne($income)
            ->assertJsonSchema('schemas/income.show.json');
    }

    /**
     * @test
     *
     * @dataProvider incomePeriodDataProvider
     */
    public function it_sets_valid_income_period_enum_values(?string $incomePeriod)
    {
        /** @var \App\Models\Application\Income */
        $income = FactoryHelpers::factory('incomes')->state('with-application')->create([
            'income_period' => $incomePeriod,
        ]);

        $this
            ->withResourceType('incomes')
            ->doRead($income->getKey())
            ->assertOk()
            ->assertFetchedOne($income)
            ->assertJsonSchema('schemas/income.show.json');
    }

    /**
     * @test
     *
     * @dataProvider incomeSituationProvider
     */
    public function it_sets_valid_income_situation_enum_values(?string $incomeSituation)
    {
        /** @var \App\Models\Application\Income */
        $income = FactoryHelpers::factory('incomes')->state('with-application')->create([
            'income_situation' => $incomeSituation,
        ]);

        $this
            ->withResourceType('incomes')
            ->doRead($income->getKey())
            ->assertOk()
            ->assertFetchedOne($income)
            ->assertJsonSchema('schemas/income.show.json');
    }

    /**
     * @test
     *
     * @dataProvider noIncomeReasonDataProvider
     */
    public function it_sets_valid_no_income_reason_enum_values(?string $noIncomeReason)
    {
        /** @var \App\Models\Application\Income */
        $income = FactoryHelpers::factory('incomes')->state('with-application')->create([
            'no_income_reason' => $noIncomeReason,
        ]);

        $this
            ->withResourceType('incomes')
            ->doRead($income->getKey())
            ->assertOk()
            ->assertFetchedOne($income)
            ->assertJsonSchema('schemas/income.show.json');
    }

    /**
     * @test
     *
     * @dataProvider reportingPeriodDataProvider
     */
    public function it_sets_valid_reporting_period_enum_values(?string $reportingPeriod)
    {
        /** @var \App\Models\Application\Income */
        $income = FactoryHelpers::factory('incomes')->state('with-application')->create([
            'reporting_period' => $reportingPeriod,
        ]);

        $this
            ->withResourceType('incomes')
            ->doRead($income->getKey())
            ->assertOk()
            ->assertFetchedOne($income)
            ->assertJsonSchema('schemas/income.show.json');
    }

    /**
     * @test
     *
     * @dataProvider sameIndustryDataProvider
     */
    public function it_sets_valid_same_industry_enum_values(?string $sameIndustry)
    {
        /** @var \App\Models\Application\Income */
        $income = FactoryHelpers::factory('incomes')->state('with-application')->create([
            'same_industry' => $sameIndustry,
        ]);

        $this
            ->withResourceType('incomes')
            ->doRead($income->getKey())
            ->assertOk()
            ->assertFetchedOne($income)
            ->assertJsonSchema('schemas/income.show.json');
    }

    public function employmentJobStatusDataProvider(): iterable
    {
        yield 'Full-Time' => ['Full-Time'];
        yield 'Part-Time' => ['Part-Time'];
        yield 'Casual' => ['Casual'];
        yield 'Contract' => ['Contract'];
        yield 'Self-Employed - Sole-Trader' => ['Self-Employed - Sole-Trader'];
        yield 'Self-Employed - Company' => ['Self-Employed - Company'];
        yield 'Self-Employed - Other' => ['Self-Employed - Other'];
        yield 'Not Gainfully Employed' => ['Not Gainfully Employed'];
        yield 'Other Income' => ['Other Income'];
        yield 'Null' => [null];
    }

    public function employmentOnProbationDataProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }

    public function incomePeriodDataProvider(): iterable
    {
        yield 'Weekly' => ['Weekly'];
        yield 'Fortnightly' => ['Fortnightly'];
        yield 'Monthly' => ['Monthly'];
        yield 'Annual' => ['Annual'];
        yield 'Null' => [null];
    }

    public function incomeSituationProvider(): iterable
    {
        yield 'Current' => ['Current'];
        yield 'Secondary' => ['Secondary'];
        yield 'Previous' => ['Previous'];
        yield 'Null' => [null];
    }

    public function noIncomeReasonDataProvider(): iterable
    {
        yield 'Student' => ['Student'];
        yield 'Travel' => ['Travel'];
        yield 'Illness' => ['Illness'];
        yield 'Prison' => ['Prison'];
        yield 'Unpaid Maternity Leave' => ['Unpaid Maternity Leave'];
        yield 'Other Reason' => ['Other Reason'];
        yield 'Null' => [null];
    }

    public function reportingPeriodDataProvider(): iterable
    {
        yield 'Previous FY' => ['Previous FY'];
        yield 'Current FY YTD' => ['Current FY YTD'];
        yield 'Projected' => ['Projected'];
        yield 'Null' => [null];
    }

    public function sameIndustryDataProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }
}
