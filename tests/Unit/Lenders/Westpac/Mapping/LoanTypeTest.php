<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\LoanType;
use App\Lenders\Integrations\Westpac\Enum\FeesType;
use App\Lenders\Integrations\Westpac\Enum\Loan\FinanceType;
use App\Lenders\Integrations\Westpac\Enum\PaymentPeriod\PeriodUnit;
use App\Lenders\Integrations\Westpac\Enum\PaymentPeriod\RepaymentIn;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class LoanTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_financed_goods()
    {
        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $dto = LoanType::fromLoan($application->loan
        );

        $this->assertSame(ModelStore::get($application->loan), $dto->UniqueID);
        $this->assertSame(FinanceType::CommercialLoan, $dto->financeType);

        $this->assertSame(60, $dto->totalLoanTerm->length);

        $this->assertNull($dto->interestRate->customerRate);
        $this->assertNull($dto->interestRate->rate);
        $this->assertSame(YesNo::Yes, $dto->interestRate->brokerageInputPattern);
        $this->assertEquals(Money::make(1_090.91), $dto->interestRate->brokerageFeeAmount);
        $this->assertEquals(Money::make(109.09), $dto->interestRate->brokerageFeeNetGST);

        $this->assertSame(PeriodUnit::Monthly, $dto->paymentPeriod->periodUnit);
        $this->assertSame(RepaymentIn::Arrears, $dto->paymentPeriod->repaymentIn);
        $this->assertSame(YesNo::No, $dto->paymentPeriod->paymentInAdvance);

        $this->assertEquals(Money::make(8_0000), $dto->summary->totalPurchasePrice);
        $this->assertEquals(Money::make(5_000), $dto->summary->totalDeposit);
        $this->assertEquals(Money::make(2_000), $dto->summary->totalNetTradeIn);

        $this->assertEquals(Money::make(1_333.33), $dto->summary->paymentsSummary->structuredPaymentsSummary->structurePaymentSummary[0]->amount);
        $this->assertSame(PeriodUnit::Monthly, $dto->summary->paymentsSummary->structuredPaymentsSummary->structurePaymentSummary[0]->periodUnit);

        $this->assertSame(FeesType::EstablishmentFee, $dto->feesList->fees[0]->feesType);
        $this->assertEquals(Money::make(450), $dto->feesList->fees[0]->amount);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
        );
    }
}
