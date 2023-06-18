<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Other;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class OtherTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_other()
    {
        $this->assertMatchesJsonSnapshot(
            Other::fromPerson($this->application->primaryApplicant())->toArray()
        );
    }

    /** @test */
    public function it_includes_change_information_if_circumstances_changes_is_true()
    {
        $this->application->primaryApplicant()->update([
            'lender' => [
                'financeOne' => [
                    'otherHasCircumstancesChanging' => true,
                ],
            ],
        ]);

        $other = Other::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertTrue($other['circumstancesChanging']);
        $this->assertArrayHasKey('changeInformation', $other);
    }

    /** @test */
    public function it_excludes_change_information_if_circumstances_changes_is_false()
    {
        $this->application->primaryApplicant()->update([
            'lender' => [
                'financeOne' => [
                    'otherHasCircumstancesChanging' => false,
                ],
            ],
        ]);

        $other = Other::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertFalse($other['circumstancesChanging']);
        $this->assertArrayNotHasKey('changeInformation', $other);
    }
}
