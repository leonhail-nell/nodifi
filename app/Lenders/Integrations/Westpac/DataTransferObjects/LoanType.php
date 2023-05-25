<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class LoanType extends DataTransferObject
{
    public string $UniqueID;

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

    public ?Enum\YesNo $drawdownLimit;

    public ?CarbonInterface $dateOfAgreement;

    public ?SummaryType $summary;

    public ?StructuredPaymentsType $structuredPayments;

    public ?Enum\YesNo $GSTToBeFinanced;

    public ?Money $GSTInterestCHP;

    public ?Money $miniumLoanAmount;

    public ?float $lineFee;

    public ?Money $monthlyFee;

    public ?AccountType $linkingAccount;

    public ?Enum\YesNo $useCustomAmount;

    public ?string $businessNameOnCard;

    public ?string $cycleDate;

    public ?string $businessLiable;

    public ?RelationshipManagerType $relationshipManager;

    public ?CardHoldersType $cardHolders;

    public ?Enum\YesNo $partOfMBSPackage;

    public ?PaymentInstructionsType $paymentInstructions;

    public ?int $instalments;

    public ?int $numberOfUpfrontPayments;

    public ?int $adjustedTerm;

    public ?string $lenderContractNumber;

    public ?Enum\YesNo $isBuyBack;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
