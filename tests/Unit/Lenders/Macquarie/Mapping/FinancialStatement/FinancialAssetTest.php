<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\FinancialStatement;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialAsset;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class FinancialAssetTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_asset(): void
    {
        $asset = $this->application->getPrimaryPerson()->assets->first();
        $financialAsset = FinancialAsset::fromAsset($asset)->withSequence(1)->toArray();

        $this->assertSame(1, $financialAsset['sequence']);
        $this->assertMatchesJsonSnapshot($financialAsset);
    }

    /** @test */
    public function it_identifies_if_liability_is_linked_to_asset(): void
    {
        $asset = $this->application->getPrimaryPerson()->assets->first();
        $financialAsset = FinancialAsset::fromAsset($asset)->withSequence(1)->toArray();

        $this->assertNotEmpty($asset->liabilities->first());
        $this->assertFalse($financialAsset['owned_outright_flag']);
    }
}
