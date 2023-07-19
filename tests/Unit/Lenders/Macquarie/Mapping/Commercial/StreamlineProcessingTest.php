<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\StreamlineProcessing;
use App\Lenders\Integrations\Macquarie\Enum\CreditOption;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class StreamlineProcessingTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_streamline_processing(): void
    {
        $this->assertMatchesJsonSnapshot(StreamlineProcessing::fromBusiness($this->application->primaryBusiness())->toArray());
    }

    /** @test */
    public function it_returns_financial_reference_and_account_reference_if_loan_statement_is_no(): void
    {
        $streamline = StreamlineProcessing::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertArrayHasKey('financial_reference', $streamline);
        $this->assertArrayHasKey('account_reference', $streamline);
    }

    /** @test */
    public function it_does_not_returns_financial_reference_and_account_reference_if_loan_statement_is_yes(): void
    {
        $this->application->loan->update([
            'lender' => [
                'macquarie' => [
                    'repaymentAffordability' => YesNo::yes(),
                    'creditOption' => CreditOption::commExpress(),
                    'loanStatement' => YesNo::yes(),
                    'financialReference' => 'FR001',
                    'accountReference' => 'sample details',
                ],
            ],
        ]);

        $streamline = StreamlineProcessing::fromBusiness($this->application->primaryBusiness())->toArray();

        $this->assertArrayNotHasKey('financial_reference', $streamline);
        $this->assertArrayNotHasKey('account_reference', $streamline);
    }
}
