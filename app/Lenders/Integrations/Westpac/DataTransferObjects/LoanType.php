<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Loan;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class LoanType extends DataTransferObject
{
    public ?Enum\Loan\FinanceType $financeType;

    public ?string $deedOfNovation;

    public ?string $purpose;

    public ?string $lenderQuoteRef;

    public ?string $productCode;

    public ?string $productName;

    public ?Money $amountRequested;

    public ?StartAndEndDatesType $contractDate;

    public ?LoanTermType $totalLoanTerm;

    public ?LoanTermType $interestOnlyTerm;

    public ?LoanTermType $fixedRateTerm;

    public ?LoanTermType $prepaidInterestTerm;

    public ?InterestRateType $interestRate;

    public ?Enum\State $state;

    public ?FeesListType $feesList;

    public ?PaymentPeriodType $paymentPeriod;

    public ?RepaymentMethodType $repaymentMethod;

    public ?ReferencesType $accountHolders;

    public ?ReferencesType $references;

    public ?YesNo $drawdownLimit;

    public ?CarbonInterface $dateOfAgreement;

    public ?SummaryType $summary;

    public ?StructuredPaymentsType $structuredPayments;

    public ?YesNo $GSTToBeFinanced;

    public ?Money $GSTInterestCHP;

    public ?Money $miniumLoanAmount;

    public ?float $lineFee;

    public ?Money $monthlyFee;

    public ?AccountType $linkingAccount;

    public ?YesNo $useCustomAmount;

    public ?string $businessNameOnCard;

    public ?string $cycleDate;

    public ?string $businessLiable;

    public ?RelationshipManagerType $relationshipManager;

    public ?CardHoldersType $cardHolders;

    public ?YesNo $partOfMBSPackage;

    public ?PaymentInstructionsType $paymentInstructions;

    public ?int $instalments;

    public ?int $numberOfUpfrontPayments;

    public ?int $adjustedTerm;

    public ?string $lenderContractNumber;

    public ?YesNo $isBuyBack;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'UniqueID' => ModelStore::remember($loan),
            'financeType' => $loan->lender?->westpac->financeType ?: Enum\Loan\FinanceType::fromNodifi($loan->loan_type),
            'totalLoanTerm' => LoanTermType::fromLoan($loan),
            'interestRate' => InterestRateType::fromLoan($loan),
            'paymentPeriod' => PaymentPeriodType::fromLoan($loan),
            'summary' => SummaryType::fromLoan($loan),
            'feesList' => FeesListType::fromLoan($loan),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
