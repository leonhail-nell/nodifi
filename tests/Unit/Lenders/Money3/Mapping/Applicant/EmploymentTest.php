<?php

namespace Tests\Unit\Lenders\Money3\Mapping\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Employment;
use App\Lenders\Integrations\Money3\Enum\IndustryType;
use App\Lenders\Integrations\Money3\Enum\ProfitType;
use App\Models\Application\Income;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class EmploymentTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_employment()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                Employment::fromModel($this->application->primaryApplicant()->incomes->first->isPAYGEmployment())->toArray(),
                ['id']
            )
        );
    }

    /**
     * @test
     *
     * @dataProvider employerNameProvider
     */
    public function it_correctly_sets_employer_name(
        string $state,
        array $employerDetails,
        string $expected
    ) {
        $this->application->primaryApplicant()->incomes()->delete();
        $income = $this->application->primaryApplicant()->incomes()->save(
            Income::factory()->for($this->application)->{$state}()->make($employerDetails)
        );

        $employment = Employment::fromModel($income)->toArray();

        $this->assertSame($expected, $employment['employerName']);
    }

    /** @test */
    public function job_title_is_always_same_with_occupation()
    {
        $this->application->primaryApplicant()->incomes()->delete();
        $income = $this->application->primaryApplicant()->incomes()->save(
            Income::factory()->for($this->application)->currentPaygEmployment()->make([
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        );

        $employment = Employment::fromModel($income)->toArray();

        $this->assertSame('Accountant', $employment['jobTitle']);
    }

    /** @test */
    public function it_sets_se_profit_type_always_to_net_when_self_employed()
    {
        $this->application->primaryApplicant()->incomes()->delete();
        $income = $this->application->primaryApplicant()->incomes()->save(
            Income::factory()->for($this->application)->currentSelfEmployed()->make([
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        );

        $employment = Employment::fromModel($income);

        EnumAssertions::assertSameEnum(ProfitType::net(), $employment->seProfitType);
    }

    /** @test */
    public function it_omits_se_profit_type_when_payg_employment()
    {
        $this->application->primaryApplicant()->incomes()->delete();
        $income = $this->application->primaryApplicant()->incomes()->save(
            Income::factory()->for($this->application)->currentPaygEmployment()->make([
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        );

        $this->assertArrayNotHasKey('seProfitType', Employment::fromModel($income)->toArray());
    }

    /** @test */
    public function it_correctly_sets_seIndustry_type()
    {
        $this->application->primaryApplicant()->incomes()->delete();
        $income = $this->application->primaryApplicant()->incomes()->save(
            Income::factory()->for($this->application)->currentPaygEmployment()->make([
                'lender' => [
                    'money3' => [
                        'industry' => 'Design, Direction and Creative Management',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        );

        $employment = Employment::fromModel($income);

        EnumAssertions::assertSameEnum(IndustryType::designDirectionAndCreativeManagement(), $employment->seIndustryType);
    }

    public function employerNameProvider(): iterable
    {
        yield 'PAYG Employment' => [
            'currentPaygEmployment',
            [
                'employer_name' => 'Babu Corporation',
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ],
            'Babu Corporation',
        ];
        yield 'Self Employed' => [
            'currentSelfEmployed',
            [
                'business_name' => 'Selfie Capture Business',
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ],
            'Selfie Capture Business',
        ];
    }
}
