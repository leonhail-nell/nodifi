<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\ExpenseType;
use App\Lenders\Integrations\Westpac\Enum\Lender\LenderName;
use App\Lenders\Integrations\Westpac\Enum\PaymentPeriod\PeriodUnit;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class ExpenseTypeTest extends TenantedTestCase
{
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_expenses()
    {
        $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

        $business = Business::with('expenses')->first();
        $dto = ExpenseType::fromExpense($business->expenses->first());

        $this->assertSame(ModelStore::get($business->expenses->first()), $dto->UniqueID);
        $this->assertValidUlid($dto->ownership->UniqueID);
        $this->assertValidUlid($dto->ownership->percentOwned[0]->UniqueID);

        $this->assertSame(PeriodUnit::Monthly, $dto->periodUnit);
        $this->assertEquals(Money::make(545), $dto->value);

        $this->assertSame(LenderName::MacquarieBank, $dto->lender->lenderName);

        $this->assertSame(ModelStore::get($business), $dto->ownership->percentOwned[0]->reference);
        $this->assertSame(100.00, $dto->ownership->percentOwned[0]->percent);

        EnumAssertions::assertSameEnumLabel(Kinds\Expense::carLoan(), $dto->expenseType);
    }
}
