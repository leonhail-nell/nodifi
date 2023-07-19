<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\FinancialStatementApplication;
use App\Lenders\Integrations\Macquarie\Enum\ApplicationType;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class FinancialStatementApplicationTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_financial_statement_application(): void
    {
        $this->assertMatchesJsonSnapshot(FinancialStatementApplication::fromApplication($this->application)->toArray());
    }

    /** @test */
    public function it_returns_correct_application_type(): void
    {
        $financialStatement = FinancialStatementApplication::fromApplication($this->application)->toArray();

        $this->assertSame($financialStatement['application_type'], ApplicationType::coBorrowerSpouse()->value);
    }
}
