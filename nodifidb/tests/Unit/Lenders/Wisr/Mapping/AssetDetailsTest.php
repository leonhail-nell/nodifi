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
                $this->traveler->getApplication()->getPrimaryPerson()->assets->first->isProperty()
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_mortgage_details_correctly()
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
    public function it_handles_a_property_without_liability()
    {
        $asset = $this->traveler->getApplication()->getPrimaryPerson()->assets->first->isProperty();
        $asset->liabilities->each->delete();

        $this->assertNull(Property::fromModel($asset->refresh())->toArray()['mortgageDetails']);
    }
}
