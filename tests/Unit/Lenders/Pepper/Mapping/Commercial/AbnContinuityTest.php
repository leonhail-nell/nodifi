<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;
use App\Models\Application\Income;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Pepper
 * @group Lenders-PepperCommercial
 */
class AbnContinuityTest extends TestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_abn_continuity_from_business()
    {
        $continuity = AbnContinuity::fromBusiness(
            Business::factory()->lmgaf()->make()
        );

        $this->assertSame('89105230019', $continuity->abn);
        $this->assertSame('105230019', $continuity->acn);
        $this->assertSame('Financial aggregation services', $continuity->mainBusinessActivity);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $continuity->industry);

        $this->assertMatchesJsonSnapshot($continuity->toArray());
    }

    /** @test */
    public function it_maps_abn_continuity_from_income()
    {
        $continuity = AbnContinuity::fromIncome(
            Income::factory()->make([
                'abn' => '89105230019',
                'nature_of_business' => 'Financial aggregation services',
                'lender' => [
                    'pepper' => [
                        'industry' => (string) IndustryType::financialAndInsuranceServices(),
                    ],
                ],
            ])
        );

        $this->assertSame('89105230019', $continuity->abn);
        $this->assertNull($continuity->acn);
        $this->assertSame('Financial aggregation services', $continuity->mainBusinessActivity);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $continuity->industry);

        $this->assertMatchesJsonSnapshot($continuity->toArray());
    }
}
