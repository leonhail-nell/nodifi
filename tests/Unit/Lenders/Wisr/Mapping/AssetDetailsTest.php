<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails\Property;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class AssetDetailsTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_property_details(): void
    {
        $this->assertMatchesJsonSnapshot(
            Property::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->assets->first->isProperty()
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_mortgage_details_correctly(): void
    {
        $asset = $this->traveler->getApplication()->getPrimaryPerson()->assets->first->isProperty();
        $asset->liabilities->first()->update([
            'amount_owing' => 1000,
            'financial_institution' => 'Wisr Auto',
        ]);
        $property = Property::fromModel($asset)->toArray();

        $this->assertSame('Wisr Auto', $property['mortgageDetails']['financialInstitution']);
        $this->assertSame(1000.00, $property['mortgageDetails']['balance']);
        $this->assertTrue($property['mortgageDetails']['isInvestmentProperty']);
    }

    /** @test */
    public function it_handles_a_property_without_liability(): void
    {
        $asset = $this->traveler->getApplication()->getPrimaryPerson()->assets->first->isProperty();
        $asset->liabilities->each->delete();

        $this->assertNull(Property::fromModel($asset->refresh())->toArray()['mortgageDetails']);
    }
}
