<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\Asset;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class AssetTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_asset()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                Asset::fromModel($this->application->primaryApplicant()->assets->first())->toArray(),
                ['owners']
            )

        );
    }

    /** @test */
    public function it_links_to_owners()
    {
        $asset = Asset::fromModel($this->application->primaryApplicant()->assets->first())->toArray();

        $this->assertEquals(1, count($asset['owners']));
    }
}
