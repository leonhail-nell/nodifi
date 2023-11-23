<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class RateEstimateTest extends ApplicationSubmission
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
    ): void {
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
    public function it_returns_null_secured_asset_details_when_app_is_unsecured(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => 'Unsecured',
        ]);

        $this->assertNull(
            RateEstimate::fromModel($application)->toArray()['securedAssetDetails']
        );
    }

    public function loanDataProvider(): array
    {
        return [
            'Secured' => ['Asset Finance', 'Motor or Leisure Vehicle', 'car'],
            'Unsecured' => ['Unsecured', 'Home Improvements', 'home-improvements'],
        ];
    }
}
