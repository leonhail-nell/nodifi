<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails\Property;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class AssetDetailsTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_property_details()
    {
        $this->assertMatchesJsonSnapshot(
            Property::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->assets->filter->isProperty()->first()
            )->toArray()
        );
    }
}
