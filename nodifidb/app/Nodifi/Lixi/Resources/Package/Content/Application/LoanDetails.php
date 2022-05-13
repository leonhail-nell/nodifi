<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\DocType;
use App\Nodifi\Lixi\Enum\Grade;
use App\Nodifi\Lixi\Enum\InterestChargeFrequency;
use App\Nodifi\Lixi\Enum\LMICover;
use App\Nodifi\Lixi\Enum\LoanType;
use App\Nodifi\Lixi\Resources\AccountNumber;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\AuthorityToOperate;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Borrowers;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\FeaturesSelected;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\LoanPurpose;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\PortfolioFund;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\SalaryPackager;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\StatementInstructions;
use App\Nodifi\Lixi\Resources\Term;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanDetails extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?float $amountAdvanced;

    public ?float $amountRequested;

    public ?float $balloonRepaymentAmount;

    public ?DateTimeImmutable $balloonRepaymentDate;

    public ?Polar $conformsWithUnderwritingStandards;

    public ?Polar $creditImpaired;

    public ?DocType $docType;

    public ?DateTimeImmutable $estimatedSettlementDate;

    public ?Grade $grade;

    public ?InterestChargeFrequency $interestChargeFrequency;

    public ?LMICover $LMICover;

    public ?float $LVR;

    public ?DateTimeImmutable $lenderLoanApprovalDate;

    public ?LoanType $loanType;

    public ?string $loyaltyProgramNumber;

    public ?DateTimeImmutable $maturityDate;

    public ?float $minimumRepaymentRate;

    public ?string $originatorReferenceID;

    public ?string $productCode;

    public ?string $productName;

    public ?float $proposedAnnualInterestRate;

    public ?Polar $SMSFLoan;

    public ?AccountNumber $accountNumber;

    public ?AuthorityToOperate $authorityToOperate;

    public ?Borrowers $borrowers;

    /** @var \App\Nodifi\Lixi\Resources\Commission[]|null */
    public ?array $commission;

    public ?EquityRelease $equityRelease;

    public ?FeaturesSelected $featuresSelected;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\LendingPurpose[]|null */
    public ?array $lendingPurpose;

    public ?LoanPurpose $loanPurpose;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Package[]|null */
    public ?array $package;

    public ?PortfolioFund $portfolioFund;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\PreferredCorrespondent[]|null */
    public ?array $preferredCorrespondent;

    public ?ProposedRepayment $proposedRepayment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\RateComposition[]|null */
    public ?array $rateComposition;

    public ?SalaryPackager $salaryPackager;

    /** @var \App\Nodifi\Lixi\Resources\Security[]|null */
    public ?array $security;

    public ?StatementInstructions $statementInstructions;

    public ?Term $term;

    public ?string $taxDeductible;

    public ?string $productSubCategory;

    public ?float $amountToBeFinanced;

    public ?string $funder;

    public ?string $lenderDDORequirementsSatisfied;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\DiscountMargin[]|null */
    public ?array $discountMargin;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'docType' => DocType::tryFrom(data_get($parameters, 'docType')),
            'loanType' => LoanType::tryFrom(data_get($parameters, 'loanType')),
            'grade' => Grade::tryFrom(data_get($parameters, 'grade')),
            'interestChargeFrequency' => InterestChargeFrequency::tryFrom(data_get($parameters, 'interestChargeFrequency')),
            'LMICover' => LMICover::tryFrom(data_get($parameters, 'LMICover')),
        ]));
    }
}
