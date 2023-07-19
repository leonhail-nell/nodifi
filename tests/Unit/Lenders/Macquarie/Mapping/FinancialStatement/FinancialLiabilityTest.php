<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\FinancialStatement;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialAsset;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialLiability;
use App\Models\Application\Liability;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class FinancialLiabilityTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_liability(): void
    {
        $liability = $this->application->getPrimaryPerson()->liabilities->first();
        $financialLiability = FinancialLiability::fromLiability($liability)
            ->withSequence(1)
            ->withAssetSequenceLink(1)
            ->toArray();

        $this->assertMatchesJsonSnapshot($financialLiability);
    }

    /** @test */
    public function it_correctly_links_sequence_for_assets_and_liabilities(): void
    {
        $liability1 = $this->application->getPrimaryPerson()->liabilities->first();
        $financialAsset1 = FinancialAsset::fromAsset($liability1->assets->first())->withSequence(1)->toArray();
        $financialLiability = FinancialLiability::fromLiability($liability1)
            ->withSequence(1)
            ->withAssetSequenceLink($financialAsset1['sequence'])
            ->toArray();

        $this->assertSame($financialLiability['asset_sequence_link'], $financialAsset1['sequence']);

        $liability2 = $this->application->getPrimaryPerson()->liabilities()->save(
            Liability::factory()->mortgageInvestment()->create([
                'interest_rate' => 3.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'AMP',
                'end_date' => '2001-12-01',
            ])
        );
        $financialLiability2 = FinancialLiability::fromLiability($liability2)
            ->withSequence(1)
            ->toArray();

        $this->assertSame($liability2->assets()->count(), 0);
        $this->assertNull($financialLiability2['asset_sequence_link']);

        $liability3 = $this->application->getPrimaryPerson()->liabilities->last();
        $financialAsset3 = FinancialAsset::fromAsset($liability3->assets->first())->withSequence(1)->toArray();
        $financialLiability3 = FinancialLiability::fromLiability($liability3)
            ->withSequence(1)
            ->withAssetSequenceLink($financialAsset3['sequence'])
            ->toArray();

        $this->assertSame($financialLiability3['asset_sequence_link'], $financialAsset3['sequence']);
    }
}
