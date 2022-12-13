<?php

namespace Tests\Feature\LenderIntegrations\Traits;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\IncomeSituation;
use Illuminate\Support\Arr;
use PepperConsumerIndividualNBSTestSeeder;
use PepperConsumerIndividualTestSeeder;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\FactoryHelpers;
use Tests\Fakes\Nodifi\Lenders\Pepper\DummyClass\ApplicantDetails;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class PepperTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /**
     * @test
     * @dataProvider applicantDetailsProvider
     */
    public function it_can_get_the_applicants_details_correctly(string $key)
    {
        $this->seed(PepperConsumerIndividualTestSeeder::class);

        $application = Application::latest()->first();

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        $this->assertMatchesSnapshot(Arr::except(data_get($actual, $key), ['0.employmentId']));
    }

    /** @test */
    public function it_can_get_the_primary_individual_applicant_details_correctly()
    {
        $this->seed(PepperConsumerIndividualTestSeeder::class);

        $application = Application::latest()->first();

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        $this->assertMatchesSnapshot(Arr::except($actual['primaryIndividualApplicant'], [
            'applicantId',
            'driversLicence',
            'passport',
            'addresses',
            'employments',
            'applicantNCCP',
            'otherName',
        ]));
    }

    /** @test */
    public function joint_income_declaration_is_available_when_application_is_non_borrowing_spouse()
    {
        $this->seed(PepperConsumerIndividualNBSTestSeeder::class);

        $application = Application::latest()->first();
        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        EnumAssertions::assertSameEnum(ApplicationType::consumerIndividualNonBorrowingSpouse(), $application->calculation->application_type);
        $this->assertArrayHasKey('jointIncomeDeclaration', data_get($actual, 'primaryIndividualApplicant'));
        $this->assertMatchesSnapshot(data_get($actual, 'primaryIndividualApplicant.jointIncomeDeclaration'));
    }

    /** @test */
    public function it_can_get_income_details_correctly()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getIncome(
            $application->incomes()->where('income_situation', '!=', IncomeSituation::previous()->value)->get()
        );

        $this->assertMatchesSnapshot(Arr::except($actual, ['0.incomeId', '1.incomeId', '2.incomeId', '3.incomeId', '4.incomeId']));
    }

    /** @test */
    public function it_can_get_basic_expenses_details_correctly()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getBasicExpenses(
            $application->expenses->where('kind_id', Expense::livingExpenses()->value)->first()
        );

        $this->assertMatchesSnapshot($actual);
    }

    /** @test */
    public function it_can_get_other_expenses_details_correctly()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getOtherExpenses(
            $application->expenses->where('kind_id', Expense::livingExpenses()->value)->first(),
            $application->expenses->where('kind_id', '<>', Expense::livingExpenses()->value)
        );

        $this->assertMatchesSnapshot($actual);
    }

    /** @test */
    public function it_can_get_applicant_asset_details_correctly()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getApplicantAssets($application->assets);

        $this->assertMatchesSnapshot(Arr::except($actual, ['0.applicantAssetId', '1.applicantAssetId', '2.applicantAssetId']));
    }

    /** @test */
    public function it_can_get_liabilities_details_correctly()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getLiabilities($application->liabilities);

        $this->assertMatchesSnapshot(Arr::except($actual, ['0.liabilityId', '1.liabilityId']));
    }

    /** @test */
    public function it_can_get_assets_details_correctly()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getAssets($application->purchases);

        $this->assertMatchesSnapshot($actual);
    }

    /** @test */
    public function it_can_get_financial_details_correctly()
    {
        $application = FactoryHelpers::factory('applications')->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getFinancialDetails($application->loan);

        $this->assertMatchesSnapshot($actual);
    }

    public function applicantDetailsProvider(): iterable
    {
        yield 'Drivers Licence Details' => ['primaryIndividualApplicant.driversLicence'];
        yield 'Passport Details' => ['primaryIndividualApplicant.passport'];
        yield 'Employments Details' => ['primaryIndividualApplicant.employments'];
        yield 'Applicant NCCP Details' => ['primaryIndividualApplicant.applicantNCCP'];
        yield 'Primary Individual Applicant Other Name' => ['primaryIndividualApplicant.otherName'];
    }
}
