<?php

namespace Tests\Feature\LenderIntegrations\Traits;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Lenders\Pepper\Enum\Format;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use PepperConsumerIndividualNBSTestSeeder;
use PepperConsumerIndividualTestSeeder;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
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
     *
     * @dataProvider applicantDetailsProvider
     */
    public function it_can_get_the_applicants_details_correctly(string $key)
    {
        Date::setTestNow('2022-12-13');

        $this->seed(PepperConsumerIndividualTestSeeder::class);

        $application = Application::latest()->first();

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        $this->assertMatchesSnapshot(Arr::except(data_get($actual, $key), ['0.employmentId']));
    }

    /**
     * @test
     *
     * @dataProvider applicantEmploymentContactProvider
     */
    public function it_correctly_identifies_the_employer_contact_number_type(string $key, string $number)
    {
        $this->seed(PepperConsumerIndividualTestSeeder::class);

        $application = Application::latest()->first();

        $application->incomes()->current()->update([
            'employment_contact_phone' => $number,
        ]);

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        tap($actual['primaryIndividualApplicant']['employments'][0]['employer'], function (object $employment) use ($key, $number) {
            $this->assertObjectHasAttribute($key, $employment);
            $this->assertSame($number, $employment->{$key});
        });
    }

    /** @test */
    public function it_correctly_handles_missing_employer_contact_number()
    {
        $this->seed(PepperConsumerIndividualTestSeeder::class);

        $application = Application::latest()->first();

        $application->incomes()->current()->update([
            'employment_contact_phone' => null,
        ]);

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        tap($actual['primaryIndividualApplicant']['employments'][0]['employer'], function (object $employment) {
            $this->assertObjectNotHasAttribute('mobile', $employment);
            $this->assertObjectNotHasAttribute('phone', $employment);
        });
    }

    /** @test */
    public function it_removes_non_numeric_characters_from_employer_contact_number()
    {
        $this->seed(PepperConsumerIndividualTestSeeder::class);

        $application = Application::latest()->first();

        $application->incomes()->current()->update([
            'employment_contact_phone' => '0400 000 000',
        ]);

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        tap($actual['primaryIndividualApplicant']['employments'][0]['employer'], function (object $employment) {
            $this->assertObjectHasAttribute('mobile', $employment);
            $this->assertSame('0400000000', $employment->mobile);
        });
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
        $application = factory(Application::class)->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getIncome(
            $application->incomes()->where('income_situation', '!=', IncomeSituation::previous()->value)->get()
        );

        $this->assertMatchesSnapshot(Arr::except($actual, ['0.incomeId', '1.incomeId', '2.incomeId', '3.incomeId', '4.incomeId']));
    }

    /** @test */
    public function it_can_get_basic_expenses_details_correctly()
    {
        $application = factory(Application::class)->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getBasicExpenses(
            $application->expenses->where('kind_id', Expense::livingExpenses()->value)->first()
        );

        $this->assertMatchesSnapshot($actual);
    }

    /** @test */
    public function it_can_get_other_expenses_details_correctly()
    {
        $application = factory(Application::class)->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getOtherExpenses(
            $application->expenses->where('kind_id', Expense::livingExpenses()->value)->first(),
            $application->expenses->where('kind_id', '<>', Expense::livingExpenses()->value)
        );

        $this->assertMatchesSnapshot($actual);
    }

    /** @test */
    public function it_can_get_applicant_asset_details_correctly()
    {
        $application = factory(Application::class)->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getApplicantAssets($application->assets);

        $this->assertMatchesSnapshot(Arr::except($actual, ['0.applicantAssetId', '1.applicantAssetId', '2.applicantAssetId']));
    }

    /** @test */
    public function it_can_get_liabilities_details_correctly()
    {
        $application = factory(Application::class)->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getLiabilities($application->liabilities);

        $this->assertMatchesSnapshot(Arr::except($actual, ['0.liabilityId', '1.liabilityId']));
    }

    /** @test */
    public function it_can_get_assets_details_correctly()
    {
        $application = factory(Application::class)->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getAssets($application->purchases);

        $this->assertMatchesSnapshot($actual);
    }

    /** @test */
    public function it_can_get_financial_details_correctly()
    {
        $application = factory(Application::class)->state('consumer-joint')->create();
        $actual = (new ApplicantDetails($application))->getFinancialDetails($application->loan);

        $this->assertMatchesSnapshot($actual);
    }

    /** @test */
    public function it_correctly_formats_unemployed_contact_details()
    {
        $application = factory(Application::class)->state('consumer-individual')->create();
        $application->incomes()->first()->update([
            'kind_id' => (string) Income::noIncome(),
            'employment_contact_person' => null,
            'employer_name' => null,
            'business_name' => null,
            'lender_pepper_industry' => null,
            'abn' => null,
            'employer_contact_phone' => null,
        ]);

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        tap($actual['primaryIndividualApplicant']['employments'][0], function (array $employment) {
            $this->assertIsObject($employment['employer']);
            $this->assertSame('{}', json_encode($employment['employer']));
        });
    }

    public function applicantDetailsProvider(): iterable
    {
        yield 'Drivers Licence Details' => ['primaryIndividualApplicant.driversLicence'];
        yield 'Passport Details' => ['primaryIndividualApplicant.passport'];
        yield 'Employments Details' => ['primaryIndividualApplicant.employments'];
        yield 'Applicant NCCP Details' => ['primaryIndividualApplicant.applicantNCCP'];
        yield 'Primary Individual Applicant Other Name' => ['primaryIndividualApplicant.otherName'];
    }

    public function applicantEmploymentContactProvider(): iterable
    {
        yield 'Mobile' => ['mobile', '0400000000'];
        yield 'Landline' => ['phone', '0881234567'];
    }

    /** @test */
    public function it_can_set_non_standard_format_for_address()
    {
        $application = factory(Application::class)->state('consumer-individual')->create();

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        tap($actual['primaryIndividualApplicant']['addresses']['currentAddress'], function ($address) {
            $this->assertArrayHasKey('addressLine1', $address);
            $this->assertSame(Format::nonStandard()->value, $address['format']);
        });

        $this->assertMatchesSnapshot($actual);
    }

    /** @test */
    public function it_formats_phone_number_for_employer()
    {
        $this->seed(PepperConsumerIndividualTestSeeder::class);

        $application = Application::latest()->first();

        $application->incomes()->current()->update([
            'employment_contact_phone' => '3454544544',
        ]);

        $actual = (new ApplicantDetails($application))->getApplicants($application->people);

        tap($actual['primaryIndividualApplicant']['employments'][0]['employer'], function (object $employment) {
            $this->assertObjectHasAttribute('mobile', $employment);
            $this->assertSame('0454544544', $employment->mobile);
        });
    }
}
