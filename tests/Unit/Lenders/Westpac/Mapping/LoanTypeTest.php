<?php

declare(strict_types=1);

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

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps financed goods', function () {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

    $dto = LoanType::fromLoan($application->loan
    );

    expect($dto->UniqueID)->toBe(ModelStore::get($application->loan));
    expect($dto->financeType)->toBe(FinanceType::CommercialLoan);

    expect($dto->totalLoanTerm->length)->toBe(60);

    expect($dto->interestRate->customerRate)->toBeNull();
    expect($dto->interestRate->rate)->toBeNull();
    expect($dto->interestRate->brokerageInputPattern)->toBe(YesNo::Yes);
    expect($dto->interestRate->brokerageFeeAmount)->toEqual(Money::make(1_090.91));
    expect($dto->interestRate->brokerageFeeNetGST)->toEqual(Money::make(109.09));

    expect($dto->paymentPeriod->periodUnit)->toBe(PeriodUnit::Monthly);
    expect($dto->paymentPeriod->repaymentIn)->toBe(RepaymentIn::Arrears);
    expect($dto->paymentPeriod->paymentInAdvance)->toBe(YesNo::No);

    expect($dto->summary->totalPurchasePrice)->toEqual(Money::make(8_0000));
    expect($dto->summary->totalDeposit)->toEqual(Money::make(5_000));
    expect($dto->summary->totalNetTradeIn)->toEqual(Money::make(2_000));

    expect($dto->summary->paymentsSummary->structuredPaymentsSummary->structurePaymentSummary[0]->amount)->toEqual(Money::make(1_333.33));
    expect($dto->summary->paymentsSummary->structuredPaymentsSummary->structurePaymentSummary[0]->periodUnit)->toBe(PeriodUnit::Monthly);

    expect($dto->feesList->fees[0]->feesType)->toBe(FeesType::EstablishmentFee);
    expect($dto->feesList->fees[0]->amount)->toEqual(Money::make(450));

    expect(
        $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
    )->toMatchSnapshot();
});
