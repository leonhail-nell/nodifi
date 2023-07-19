<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitQuote;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class SubmitQuoteTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_quote(): void
    {
        $this->assertMatchesJsonSnapshot(SubmitQuote::fromLoan($this->application->loan)->toArray());
    }

    /** @test */
    public function it_includes_effective_rate_for_commercial_app(): void
    {
        $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

        $this->assertSame(FinanceType::chattelMortgage(), FinanceType::fromNodifi($this->application->calculation->application_type));
        $this->assertArrayHasKey('effective_rate', $quote);
    }
}
