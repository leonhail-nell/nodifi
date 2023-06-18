<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Financial;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class FinancialTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_financial_details()
    {
        $this->assertMatchesJsonSnapshot(Financial::fromPurchase($this->application->purchases->first())->toArray());
    }
}
