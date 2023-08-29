<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\LiabilityType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Expense;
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
class LiabilityTypeTest extends TenantedTestCase
{
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_a_liability()
    {
        $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

        $dto = LiabilityType::fromLiability(
            $liability = Liability::query()->whereHas(
                'application',
                fn ($query) => $query->where('guid', $application->guid)
            )->first(),
        );

        $this->assertSame(ModelStore::get($liability), $dto->UniqueID);
        $this->assertSame(YesNo::No, $dto->clearingFromThisLoan);
        $this->assertSame('A simple car loan', $dto->description);
        $this->assertSame(Enum\Liability\LiabilityType::Other, $dto->liabilityType);
        $this->assertEquals(Money::make(28_500), $dto->unpaidBalance);
        $this->assertEquals(Money::make(33_500), $dto->value);

        $this->assertCount(1, $dto->expense);
        $this->assertEquals(Money::make(545), $dto->expense[0]->value);
        $this->assertEquals(Enum\PaymentPeriod\PeriodUnit::Monthly, $dto->expense[0]->periodUnit);
        EnumAssertions::assertSameEnumLabel(Expense::carLoan(), $dto->expense[0]->expenseType);
    }
}
