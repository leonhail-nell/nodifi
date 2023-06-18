<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\StandardEmployment;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
class StandardEmploymentTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_standard_employment()
    {
        $person = $this->application->getPrimaryPerson();

        $standard = StandardEmployment::fromPerson($person);

        $this->assertSame(141, $standard->guarantorEmployment->duration);
        $this->assertEquals(141, $standard->standardEmployments->current->unemployed[0]->duration);
        $this->assertIsObject($standard->standardEmployments->previous);

        $this->assertIsBool($standard->receivesPaygIncome);
        $this->assertSame(false, $standard->receivesPaygIncome);
    }
}
