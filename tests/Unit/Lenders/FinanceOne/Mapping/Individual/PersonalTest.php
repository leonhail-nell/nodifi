<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Personal;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class PersonalTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_personal()
    {
        $this->assertMatchesJsonSnapshot(
            Personal::fromPerson($this->application->primaryApplicant())->toArray()
        );

    }

    /** @test */
    public function it_returns_not_listed_if_visa_type_not_set()
    {
        $applicant = Personal::fromPerson(
            $this->application->primaryApplicant()
        )->toArray();

        $this->assertSame('not_listed', $applicant['visaType']);
    }
}
