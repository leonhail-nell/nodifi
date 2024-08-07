<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\Funder;
use App\Nodifi\Lixi\Enum\InterestChargeFrequency;
use App\Nodifi\Lixi\Enum\LoanType;
use App\Nodifi\Lixi\Enum\StatementCycle;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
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
use Carbon\CarbonInterface;

class LoanDetails extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $accelerationPercentage;

    public ?FinancialAccount $accountNumber;

    /** @var float|int|null */
    public $amountRequested;

    /** @var float|int|null */
    public $amountRequestedInclusive;

    public ?AmountInForeignCurrency $amountRequestedInForeignCurrency;

    /** @var float|int|null */
    public $amountToBeFinanced;

    public ?AuthorityToOperate $authorityToOperate;

    /** @var float|int|null */
    public $balloonRepaymentAmount;

    public ?CarbonInterface $balloonRepaymentDate;

    public ?Borrowers $borrowers;

    public ?BulkReduction $bulkReduction;

    public ?YesNo $buyNowPayLater;

    public ?YesNo $cashout;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Commission[]|null */
    public ?array $commission;

    public ?YesNo $considerLowerLimitIfNotEligible;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\DiscountMargin[]|null */
    public ?array $discountMargin;

    public ?DocumentationInstructions $documentationInstructions;

    public ?DSH $DSH;

    public ?EquityRelease $equityRelease;

    public ?CarbonInterface $estimatedSettlementDate;

    public ?YesNo $exactAssetNotIdentified;

    public ?FeaturesSelected $featuresSelected;

    public ?Funder $funder;

    /** @var \App\Nodifi\Lixi\Resources\Types\FundsDisbursement[]|null */
    public ?array $fundsDisbursement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Guarantor[]|null */
    public ?array $guarantor;

    public ?InterestChargeFrequency $interestCalculationFrequency;

    public ?InterestChargeFrequency $interestChargeFrequency;

    public ?YesNo $isAmountRequestedInForeignCurrency;

    public ?YesNo $isEquityRelease;

    public ?YesNo $lenderDDORequirementsSatisfied;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\LendingPurpose[]|null */
    public ?array $lendingPurpose;

    public ?LoanPurpose $loanPurpose;

    public ?LoanType $loanType;

    public ?string $loyaltyProgramNumber;

    /** @var float|int|null */
    public $LVR;

    public ?YesNo $mainProduct;

    public ?CarbonInterface $maturityDate;

    /** @var float|int|null */
    public $minimumRepaymentRate;

    public ?YesNo $negativelyGeared;

    /** @var float|int|null */
    public $negativelyGearedPercentage;

    public ?YesNo $nominateBalloonRepayment;

    public ?string $originatorReferenceID;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Package[]|null */
    public ?array $package;

    public ?string $productCode;

    public ?string $productName;

    public ?string $productSubCategory;

    /** @var float|int|null */
    public $proposedAnnualInterestRate;

    public ?ProposedRepayment $proposedRepayment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\RateComposition[]|null */
    public ?array $rateComposition;

    /** @var float|int|null */
    public $revertInterestRate;

    public ?YesNo $secured;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Security[]|null */
    public ?array $security;

    public ?YesNo $SMSFLoan;

    public ?Software $software;

    public ?string $specialConcessionCode;

    public ?StatementCycle $statementCycle;

    public ?StatementInstructions $statementInstructions;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\SupplementaryCardholder[]|null */
    public ?array $supplementaryCardholder;

    public ?YesNo $taxDeductible;

    public ?string $templateID;

    public ?Term $term;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\TermsAndConditions[]|null */
    public ?array $termsAndConditions;

    public ?string $x_MasterAgreement;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'SMSFLoan' => YesNo::tryFrom(data_get($parameters, 'SMSFLoan')),
            'balloonRepaymentDate' => $this->parseDate(data_get($parameters, 'balloonRepaymentDate')),
            'buyNowPayLater' => YesNo::tryFrom(data_get($parameters, 'buyNowPayLater')),
            'cashout' => YesNo::tryFrom(data_get($parameters, 'cashout')),
            'considerLowerLimitIfNotEligible' => YesNo::tryFrom(data_get($parameters, 'considerLowerLimitIfNotEligible')),
            'estimatedSettlementDate' => $this->parseDate(data_get($parameters, 'estimatedSettlementDate')),
            'exactAssetNotIdentified' => YesNo::tryFrom(data_get($parameters, 'exactAssetNotIdentified')),
            'funder' => Funder::tryFrom(data_get($parameters, 'funder')),
            'interestCalculationFrequency' => InterestChargeFrequency::tryFrom(data_get($parameters, 'interestCalculationFrequency')),
            'interestChargeFrequency' => InterestChargeFrequency::tryFrom(data_get($parameters, 'interestChargeFrequency')),
            'isAmountRequestedInForeignCurrency' => YesNo::tryFrom(data_get($parameters, 'isAmountRequestedInForeignCurrency')),
            'isEquityRelease' => YesNo::tryFrom(data_get($parameters, 'isEquityRelease')),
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

    public function references(): array
    {
        return [
            'x_MasterAgreement',
        ];
    }
}
