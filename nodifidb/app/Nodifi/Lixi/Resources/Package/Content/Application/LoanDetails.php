<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\Funder;
use App\Nodifi\Lixi\Enum\InterestChargeFrequency;
use App\Nodifi\Lixi\Enum\LoanType;
use App\Nodifi\Lixi\Enum\StatementCycle;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\AuthorityToOperate;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Borrowers;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\BulkReduction;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\DSH;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\FeaturesSelected;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\LoanPurpose;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Software;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\StatementInstructions;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term;
use App\Nodifi\Lixi\Resources\Types\AmountInForeignCurrency;
use App\Nodifi\Lixi\Resources\Types\DocumentationInstructions;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanDetails extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_MasterAgreement;

    /** @var float|int|null */
    public $LVR;

    /** @var float|int|null */
    public $accelerationPercentage;

    /** @var float|int|null */
    public $amountRequested;

    /** @var float|int|null */
    public $amountRequestedInclusive;

    /** @var float|int|null */
    public $amountToBeFinanced;

    /** @var float|int|null */
    public $balloonRepaymentAmount;

    /** @var float|int|null */
    public $minimumRepaymentRate;

    /** @var float|int|null */
    public $proposedAnnualInterestRate;

    /** @var float|int|null */
    public $revertInterestRate;

    public ?AmountInForeignCurrency $amountRequestedInForeignCurrency;

    public ?AuthorityToOperate $authorityToOperate;

    public ?Borrowers $borrowers;

    public ?BulkReduction $bulkReduction;

    public ?DSH $DSH;

    public ?DateTimeImmutable $balloonRepaymentDate;

    public ?DateTimeImmutable $estimatedSettlementDate;

    public ?DateTimeImmutable $maturityDate;

    public ?DocumentationInstructions $documentationInstructions;

    public ?EquityRelease $equityRelease;

    public ?FeaturesSelected $featuresSelected;

    public ?FinancialAccount $accountNumber;

    public ?Funder $funder;

    public ?InterestChargeFrequency $interestCalculationFrequency;

    public ?InterestChargeFrequency $interestChargeFrequency;

    public ?LoanPurpose $loanPurpose;

    public ?LoanType $loanType;

    public ?ProposedRepayment $proposedRepayment;

    public ?Software $software;

    public ?StatementCycle $statementCycle;

    public ?StatementInstructions $statementInstructions;

    public ?Term $term;

    public ?YesNo $SMSFLoan;

    public ?YesNo $buyNowPayLater;

    public ?YesNo $considerLowerLimitIfNotEligible;

    public ?YesNo $exactAssetNotIdentified;

    public ?YesNo $isAmountRequestedInForeignCurrency;

    public ?YesNo $lenderDDORequirementsSatisfied;

    public ?YesNo $mainProduct;

    public ?YesNo $negativelyGeared;

    public ?YesNo $nominateBalloonRepayment;

    public ?YesNo $secured;

    public ?YesNo $taxDeductible;

    public ?string $loyaltyProgramNumber;

    public ?string $originatorReferenceID;

    public ?string $productCode;

    public ?string $productName;

    public ?string $productSubCategory;

    public ?string $specialConcessionCode;

    public ?string $templateID;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Commission[]|null */
    public ?array $commission;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\DiscountMargin[]|null */
    public ?array $discountMargin;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Guarantor[]|null */
    public ?array $guarantor;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\LendingPurpose[]|null */
    public ?array $lendingPurpose;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Package[]|null */
    public ?array $package;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\RateComposition[]|null */
    public ?array $rateComposition;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Security[]|null */
    public ?array $security;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\SupplementaryCardholder[]|null */
    public ?array $supplementaryCardholder;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\TermsAndConditions[]|null */
    public ?array $termsAndConditions;

    /** @var \App\Nodifi\Lixi\Resources\Types\FundsDisbursement[]|null */
    public ?array $fundsDisbursement;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'SMSFLoan' => YesNo::tryFrom(data_get($parameters, 'SMSFLoan')),
            'balloonRepaymentDate' => $this->parseDate(data_get($parameters, 'balloonRepaymentDate')),
            'buyNowPayLater' => YesNo::tryFrom(data_get($parameters, 'buyNowPayLater')),
            'considerLowerLimitIfNotEligible' => YesNo::tryFrom(data_get($parameters, 'considerLowerLimitIfNotEligible')),
            'estimatedSettlementDate' => $this->parseDate(data_get($parameters, 'estimatedSettlementDate')),
            'exactAssetNotIdentified' => YesNo::tryFrom(data_get($parameters, 'exactAssetNotIdentified')),
            'funder' => Funder::tryFrom(data_get($parameters, 'funder')),
            'interestCalculationFrequency' => InterestChargeFrequency::tryFrom(data_get($parameters, 'interestCalculationFrequency')),
            'interestChargeFrequency' => InterestChargeFrequency::tryFrom(data_get($parameters, 'interestChargeFrequency')),
            'isAmountRequestedInForeignCurrency' => YesNo::tryFrom(data_get($parameters, 'isAmountRequestedInForeignCurrency')),
            'lenderDDORequirementsSatisfied' => YesNo::tryFrom(data_get($parameters, 'lenderDDORequirementsSatisfied')),
            'loanType' => LoanType::tryFrom(data_get($parameters, 'loanType')),
            'mainProduct' => YesNo::tryFrom(data_get($parameters, 'mainProduct')),
            'maturityDate' => $this->parseDate(data_get($parameters, 'maturityDate')),
            'negativelyGeared' => YesNo::tryFrom(data_get($parameters, 'negativelyGeared')),
            'nominateBalloonRepayment' => YesNo::tryFrom(data_get($parameters, 'nominateBalloonRepayment')),
            'secured' => YesNo::tryFrom(data_get($parameters, 'secured')),
            'statementCycle' => StatementCycle::tryFrom(data_get($parameters, 'statementCycle')),
            'taxDeductible' => YesNo::tryFrom(data_get($parameters, 'taxDeductible')),
        ]));
    }
}
