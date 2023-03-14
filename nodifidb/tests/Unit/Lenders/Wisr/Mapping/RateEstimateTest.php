<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use Tests\Unit\Lenders\Wisr\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class RateEstimateTest extends ApplicationSubmissionTest
{
    /**
     * @test
     *
     * @dataProvider loanDataProvider
     */
    public function it_correctly_sets_loan_purpose(
        string $loanType,
        string $purpose,
        string $expected
    ) {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => $loanType,
            'personal_loan_reason' => $purpose,
        ]);

        $this->assertSame(
            $expected,
            RateEstimate::fromModel($application)->toArray()['loanPurpose']
        );
    }

    /** @test */
    public function it_returns_null_secured_asset_details_when_purchases_is_empty()
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => 'Unsecured',
        ]);
        $application->purchases()->delete();

        $this->assertNull(
            RateEstimate::fromModel($application)->toArray()['securedAssetDetails']
        );
    }

    public function loanDataProvider(): array
    {
        return [
            'Secured' => ['Asset Finance', 'Motor or Leisure Vehicle', 'car'],
            'Unsecured' => ['Unsecured', 'Funeral Expenses', 'funeral'],
        ];
    }
}
