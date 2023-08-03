<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails\Property\MortgageDetails;
use App\Nodifi\Enum\Values\Lookups\Wisr\Frequency;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class MortgageDetailsTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_a_mortgage_detail_object(): void
    {
        $this->assertMatchesJsonSnapshot(
            MortgageDetails::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()
                    ->assets->first->isProperty()
                    ->liabilities->first()
            )->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider repaymentAmountProvider
     */
    public function it_computes_repayment_amount_correctly(
        float $actualAmount,
        float $expectedAmount,
        string $actualFrequency,
        string $expectedFrequency
    ): void {
        $liability = $this->traveler->getApplication()->getPrimaryPerson()
            ->assets->first->isProperty()
            ->liabilities->first();

        $liability->expenses->first()->update([
            'payment_amount' => $actualAmount,
            'payment_frequency' => $actualFrequency,
        ]);

        tap(
            MortgageDetails::fromModel($liability)->toArray(),
            function (array $serialised) use ($expectedAmount) {
                $this->assertEquals($expectedAmount, $serialised['repaymentAmount']);
                $this->assertSame(Frequency::monthly()->value, $serialised['repaymentFrequency']);
            }
        );
    }

    public function repaymentAmountProvider(): array
    {
        return [
            'Monthly' => [119442.0, 119442.0, 'Monthly', 'monthly'],
            'Weekly' => [119442.0, 517582.0, 'Weekly', 'weekly'],
            'Fortnightly' => [119442.0, 258791.0, 'Fortnightly', 'fortnightly'],
        ];
    }
}
