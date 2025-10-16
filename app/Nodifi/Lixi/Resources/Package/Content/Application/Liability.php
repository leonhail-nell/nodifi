<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ClearingFromOtherSource;
use App\Nodifi\Lixi\Enum\ClearingFromThisLoan;
use App\Nodifi\Lixi\Enum\CreditCardType;
use App\Nodifi\Lixi\Enum\InterestChargeFrequency;
use App\Nodifi\Lixi\Enum\LiabilityType;
use App\Nodifi\Lixi\Enum\NccpStatus;
use App\Nodifi\Lixi\Enum\PrimaryPurposeLoanPurpose;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasOwners;
use App\Nodifi\Lixi\Resources\Contracts\IdentifiesOwnership;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Arrears;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\DSH;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\FeaturesSelected;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\OriginalTerm;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Package;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PublicAuthorityOwed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\RemainingTerm;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Security;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Software;
use App\Nodifi\Lixi\Resources\Types\AmountInForeignCurrency;
use App\Nodifi\Lixi\Resources\Types\DocumentationInstructions;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class Liability extends LixiDataTransferObject implements IdentifiesOwnership
{
    use HasOwners {
        ownership as baseOwnership;
    }
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $accelerationPercentage;

    public ?FinancialAccount $accountNumber;

    /** @var float|int|null */
    public $annualInterestRate;

    public ?Arrears $arrears;

    /** @var float|int|null */
    public $availableForRedrawAmount;

    /** @var float|int|null */
    public $balloonRepaymentAmount;

    public ?CarbonInterface $balloonRepaymentDate;

    public ?YesNo $buyNowPayLater;

    public ?ClearingFromOtherSource $clearingFromOtherSource;

    /** @var float|int|null */
    public $clearingFromOtherSourceAmount;

    public ?ClearingFromThisLoan $clearingFromThisLoan;

    /** @var float|int|null */
    public $clearingFromThisLoanAmount;

    public ?YesNo $closingOnSettlement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\ContinuingRepayment[]|null */
    public ?array $continuingRepayment;

    public ?CreditCardType $creditCardType;

    /** @var float|int|null */
    public $creditLimit;

    public ?string $creditRiskGrade;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\DiscountMargin[]|null */
    public ?array $discountMargin;

    public ?DocumentationInstructions $documentationInstructions;

    public ?DSH $DSH;

    public ?YesNo $fastRefinance;

    public ?FeaturesSelected $featuresSelected;

    public ?YesNo $hasArrears;

    public ?YesNo $hasPreviousArrears;

    public ?YesNo $hasUndrawnFunds;

    /** @var float|int|null */
    public $inAdvanceAmount;

    public ?InterestChargeFrequency $interestCalculationFrequency;

    public ?InterestChargeFrequency $interestChargeFrequency;

    public ?YesNo $isOriginalAmountRequestedInForeignCurrency;

    public ?string $lenderAssessmentReason;

    public ?YesNo $lenderAssessmentRequired;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\LendingPurpose[]|null */
    public ?array $lendingPurpose;

    public ?YesNo $limitExceededCurrently;

    public ?YesNo $limitExceededPreviously;

    /** @var float|int|null */
    public $LVR;

    public ?CarbonInterface $maturityDate;

    /** @var float|int|null */
    public $minimumRepaymentRate;

    public ?NccpStatus $NCCPStatus;

    public ?YesNo $negativelyGeared;

    /** @var float|int|null */
    public $negativelyGearedPercentage;

    /** @var float|int|null */
    public $newLimit;

    /** @var float|int|null */
    public $nonCapitalisedInterest;

    /** @var float|int|null */
    public $originalAmount;

    public ?AmountInForeignCurrency $originalAmountRequestedInForeignCurrency;

    public ?PrimaryPurposeLoanPurpose $originalLoanPurpose;

    public ?OriginalTerm $originalTerm;

    public ?CarbonInterface $originationDate;

    public ?string $originatorReferenceID;

    /** @var float|int|null */
    public $outstandingBalance;

    public ?YesNo $overdrawn;

    public ?Package $package;

    public ?PercentOwned $percentOwned;

    public ?string $productCode;

    public ?string $productName;

    public ?PublicAuthorityOwed $publicAuthorityOwed;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\RateComposition[]|null */
    public ?array $rateComposition;

    /** @var float|int|null */
    public $refinanceAmount;

    /** @var float|int|null */
    public $refinanceCosts;

    public ?RemainingTerm $remainingTerm;

    public ?CarbonInterface $repaidDate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Repayment[]|null */
    public ?array $repayment;

    /** @var float|int|null */
    public $revertInterestRate;

    public ?YesNo $secured;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Security[]|null */
    public ?array $security;

    public ?YesNo $SMSFLoan;

    public ?Software $software;

    public ?YesNo $suspended;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\TermsAndConditions[]|null */
    public ?array $termsAndConditions;

    public ?LiabilityType $type;

    /** @var float|int|null */
    public $undrawnAmount;

    public ?YesNo $verified;

    public ?YesNo $writtenOff;

    public ?string $x_CustomerTransactionAnalysis;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        if (! $type = LiabilityType::tryFrom(data_get($parameters, 'description'))) {
            $type = LiabilityType::tryFrom(data_get($parameters, 'type'));
        }

        parent::__construct(array_merge($parameters, [
            'NCCPStatus' => NccpStatus::tryFrom(data_get($parameters, 'NCCPStatus')),
            'SMSFLoan' => YesNo::tryFrom(data_get($parameters, 'SMSFLoan')),
            'balloonRepaymentDate' => $this->parseDate(data_get($parameters, 'balloonRepaymentDate')),
            'buyNowPayLater' => YesNo::tryFrom(data_get($parameters, 'buyNowPayLater')),
            'clearingFromOtherSource' => ClearingFromOtherSource::tryFrom(data_get($parameters, 'clearingFromOtherSource')),
            'clearingFromThisLoan' => ClearingFromThisLoan::tryFrom(data_get($parameters, 'clearingFromThisLoan')),
            'closingOnSettlement' => YesNo::tryFrom(data_get($parameters, 'closingOnSettlement')),
            'creditCardType' => CreditCardType::tryFrom(data_get($parameters, 'creditCardType')),
            'fastRefinance' => YesNo::tryFrom(data_get($parameters, 'fastRefinance')),
            'hasArrears' => YesNo::tryFrom(data_get($parameters, 'hasArrears')),
            'hasPreviousArrears' => YesNo::tryFrom(data_get($parameters, 'hasPreviousArrears')),
            'hasUndrawnFunds' => YesNo::tryFrom(data_get($parameters, 'hasUndrawnFunds')),
            'interestCalculationFrequency' => InterestChargeFrequency::tryFrom(data_get($parameters, 'interestCalculationFrequency')),
            'interestChargeFrequency' => InterestChargeFrequency::tryFrom(data_get($parameters, 'interestChargeFrequency')),
            'isOriginalAmountRequestedInForeignCurrency' => YesNo::tryFrom(data_get($parameters, 'isOriginalAmountRequestedInForeignCurrency')),
            'lenderAssessmentRequired' => YesNo::tryFrom(data_get($parameters, 'lenderAssessmentRequired')),
            'limitExceededCurrently' => YesNo::tryFrom(data_get($parameters, 'limitExceededCurrently')),
            'limitExceededPreviously' => YesNo::tryFrom(data_get($parameters, 'limitExceededPreviously')),
            'maturityDate' => $this->parseDate(data_get($parameters, 'maturityDate')),
            'negativelyGeared' => YesNo::tryFrom(data_get($parameters, 'negativelyGeared')),
            'originalLoanPurpose' => PrimaryPurposeLoanPurpose::tryFrom(data_get($parameters, 'originalLoanPurpose')),
            'originationDate' => $this->parseDate(data_get($parameters, 'originationDate')),
            'overdrawn' => YesNo::tryFrom(data_get($parameters, 'overdrawn')),
            'repaidDate' => $this->parseDate(data_get($parameters, 'repaidDate')),
            'secured' => YesNo::tryFrom(data_get($parameters, 'secured')),
            'suspended' => YesNo::tryFrom(data_get($parameters, 'suspended')),
            'type' => $type,
            'verified' => YesNo::tryFrom(data_get($parameters, 'verified')),
            'writtenOff' => YesNo::tryFrom(data_get($parameters, 'writtenOff')),
        ]));
    }

    public function toNodifi(): array
    {
        return collect([
            'kind_id' => $this->type?->liabilityKind(),
            'amount_owing' => $this->clearingFromThisLoanAmount ?: $this->outstandingBalance,
            'to_be_paid_out' => $this->clearingFromThisLoan?->toNodifi(),
            'financial_institution' => $this->accountNumber?->financialInstitutionName(),
            'other_institution' => $this->accountNumber?->otherFinancialInstitutionName(),
            'loan_account_number' => $this->accountNumber?->accountNumber,
        ])->when(
            $this->type?->equals(
                LiabilityType::creditCard(),
                LiabilityType::lineOfCredit(),
                LiabilityType::overdraft(),
                LiabilityType::storeCard(),
                LiabilityType::buyNowPayLater(),
            ),
            fn (Collection $collection) => $collection->merge(['credit_limit' => $this->creditLimit]),
            fn (Collection $collection) => $collection->merge(['amount_financed' => $this->creditLimit]),
        )->toArray();
    }

    public function monthlyRepaymentAmount(): float
    {
        return collect($this->repayment)->sum->toMonthly();
    }

    public function isSecuredMortgage(): bool
    {
        return collect($this->security ?: [])
            ->filter(fn (Security $security) => $security->priority?->isMortgage() ?: false)
            ->isNotEmpty();
    }

    public function ownership(?iterable $owners = null): Collection
    {
        return $this->baseOwnership(
            collect($this->percentOwned->owner ?? [])
                ->filter(fn (Owner $owner) => $owner->percent > 0)
        );
    }

    public function references(): array
    {
        return [
            'x_CustomerTransactionAnalysis',
        ];
    }
}
