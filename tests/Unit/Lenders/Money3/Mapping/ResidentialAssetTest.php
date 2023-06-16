<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\ResidentialAsset;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class ResidentialAssetTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_residential_asset()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                ResidentialAsset::fromModel($this->application->primaryApplicant()->assets->first->isOwnerOccupied())->toArray(),
                ['owners']
            )

        );
    }

    /** @test */
    public function it_links_to_owners()
    {
        $residentialAsset = ResidentialAsset::fromModel($this->application->primaryApplicant()->assets->first->isOwnerOccupied())->toArray();

        $this->assertEquals(2, count($residentialAsset['owners']));
    }
}
