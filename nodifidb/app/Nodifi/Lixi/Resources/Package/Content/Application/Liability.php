<?php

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
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Arrears;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\DSH;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\FeaturesSelected;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\OriginalTerm;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Package;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\RemainingTerm;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Software;
use App\Nodifi\Lixi\Resources\Types\AmountInForeignCurrency;
use App\Nodifi\Lixi\Resources\Types\DocumentationInstructions;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Liability extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_CustomerTransactionAnalysis;

    /** @var float|int|null */
    public $LVR;

    /** @var float|int|null */
    public $accelerationPercentage;

    /** @var float|int|null */
    public $annualInterestRate;

    /** @var float|int|null */
    public $availableForRedrawAmount;

    /** @var float|int|null */
    public $balloonRepaymentAmount;

    /** @var float|int|null */
    public $clearingFromOtherSourceAmount;

    /** @var float|int|null */
    public $clearingFromThisLoanAmount;

    /** @var float|int|null */
    public $creditLimit;

    /** @var float|int|null */
    public $inAdvanceAmount;

    /** @var float|int|null */
    public $minimumRepaymentRate;

    /** @var float|int|null */
    public $negativelyGearedPercentage;

    /** @var float|int|null */
    public $newLimit;

    /** @var float|int|null */
    public $nonCapitalisedInterest;

    /** @var float|int|null */
    public $originalAmount;

    /** @var float|int|null */
    public $outstandingBalance;

    /** @var float|int|null */
    public $refinanceAmount;

    /** @var float|int|null */
    public $refinanceCosts;

    /** @var float|int|null */
    public $revertInterestRate;

    /** @var float|int|null */
    public $undrawnAmount;

    public ?AmountInForeignCurrency $originalAmountRequestedInForeignCurrency;

    public ?Arrears $arrears;

    public ?ClearingFromOtherSource $clearingFromOtherSource;

    public ?ClearingFromThisLoan $clearingFromThisLoan;

    public ?CreditCardType $creditCardType;

    public ?DSH $DSH;

    public ?DateTimeImmutable $balloonRepaymentDate;

    public ?DateTimeImmutable $maturityDate;

    public ?DateTimeImmutable $originationDate;

    public ?DateTimeImmutable $repaidDate;

    public ?DocumentationInstructions $documentationInstructions;

    public ?FeaturesSelected $featuresSelected;

    public ?FinancialAccount $accountNumber;

    public ?InterestChargeFrequency $interestCalculationFrequency;

    public ?InterestChargeFrequency $interestChargeFrequency;

    public ?LiabilityType $type;

    public ?NccpStatus $NCCPStatus;

    public ?OriginalTerm $originalTerm;

    public ?Package $package;

    public ?PercentOwned $percentOwned;

    public ?PrimaryPurposeLoanPurpose $originalLoanPurpose;

    public ?RemainingTerm $remainingTerm;

    public ?Software $software;

    public ?YesNo $SMSFLoan;

    public ?YesNo $buyNowPayLater;

    public ?YesNo $closingOnSettlement;

    public ?YesNo $fastRefinance;

    public ?YesNo $hasArrears;

    public ?YesNo $hasPreviousArrears;

    public ?YesNo $hasUndrawnFunds;

    public ?YesNo $isOriginalAmountRequestedInForeignCurrency;

    public ?YesNo $lenderAssessmentRequired;

    public ?YesNo $limitExceededCurrently;

    public ?YesNo $limitExceededPreviously;

    public ?YesNo $negativelyGeared;

    public ?YesNo $overdrawn;

    public ?YesNo $secured;

    public ?YesNo $suspended;

    public ?YesNo $verified;

    public ?YesNo $writtenOff;

    public ?string $creditRiskGrade;

    public ?string $description;

    public ?string $lenderAssessmentReason;

    public ?string $originatorReferenceID;

    public ?string $productCode;

    public ?string $productName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\ContinuingRepayment[]|null */
    public ?array $continuingRepayment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\DiscountMargin[]|null */
    public ?array $discountMargin;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\LendingPurpose[]|null */
    public ?array $lendingPurpose;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\RateComposition[]|null */
    public ?array $rateComposition;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Repayment[]|null */
    public ?array $repayment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Security[]|null */
    public ?array $security;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\TermsAndConditions[]|null */
    public ?array $termsAndConditions;

    public function __construct(array $parameters = [])
    {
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
            'type' => LiabilityType::tryFrom(data_get($parameters, 'type')),
            'verified' => YesNo::tryFrom(data_get($parameters, 'verified')),
            'writtenOff' => YesNo::tryFrom(data_get($parameters, 'writtenOff')),
        ]));
    }
}
