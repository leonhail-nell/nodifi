<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\LenderType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class LenderTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_lender_from_expense()
    {
        $dto = LenderType::fromExpense(Expense::factory()->create([
            'financial_institution' => FinancialInstitution::bankOfSouthAustralia(),
        ]));

        $this->assertSame(Enum\Lender\LenderName::BankSA, $dto->lenderName);
    }
}
