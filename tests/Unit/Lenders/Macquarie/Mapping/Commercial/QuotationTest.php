<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Quotation;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class QuotationTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_quotation(): void
    {
        $this->assertMatchesJsonSnapshot(
            Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray(),
        );
    }

    /** @test */
    public function it_should_return_asset_cost_greater_than_zero(): void
    {
        $quotation = Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray();

        $this->assertGreaterThan(0, $quotation['asset_cost']);
    }
}
