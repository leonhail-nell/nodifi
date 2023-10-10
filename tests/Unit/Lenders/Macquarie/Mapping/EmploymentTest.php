<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\Employment;
use App\Lenders\Integrations\Macquarie\Enum\EmploymentType;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeSituation;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class EmploymentTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider jobStatusProvider
     */
    public function it_return_employer_address_if_employment_job_status_is_not_other(
        string $jobStatus
    ): void {
        $person = $this->application->primaryApplicant();
        $person->incomes()->delete();

        $person->incomes()->save(
            $income = Income::factory()->create([
                'employment_job_status' => (string) EmploymentJobStatus::$jobStatus(),
                'income_situation' => (string) IncomeSituation::current(),
            ])
        )->application()->associate($this->application)->save();

        Address::factory()->create()->incomes()->save($income);

        $this->assertArrayHasKey('employer_address', Employment::fromPerson($person)->toArray());
    }

    /** @test */
    public function it_wil_not_include_employer_address_if_employment_job_status_other(): void
    {
        $person = $this->application->primaryApplicant();
        $person->incomes()->delete();

        $person->incomes()->save(
            Income::factory()->centrelink()->make([
                'income_situation' => (string) IncomeSituation::current(),
                'employment_job_status' => (string) EmploymentJobStatus::otherIncome(),
            ])
        )->application()->associate($this->application)->save();

        $this->assertArrayNotHasKey('employer_address', Employment::fromPerson($person)->toArray());
    }

    /** @test */
    public function it_will_set_the_employment_type_to_self_employed_by_default(): void
    {
        $person = $this->application->primaryApplicant();

        $income = $person->incomes->first->isCurrent();
        $income->update([
            'employment_job_status' => null,
        ]);

        $this->assertSame((string) EmploymentType::selfEmployedContractor(), (string) Employment::fromPerson($person)->toArray()['employment_type']);
    }

    public function jobStatusProvider(): iterable
    {
        yield 'Full Time' => ['fullTime'];
        yield 'Part Time' => ['partTime'];
        yield 'Casual' => ['casual'];
        yield 'Self Employed' => ['selfEmployedSoleTrader'];
    }
}
