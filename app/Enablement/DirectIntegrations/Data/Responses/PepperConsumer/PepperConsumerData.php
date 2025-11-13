<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer;

use App\Enablement\DirectIntegrations\Data\Responses\LenderSpecificFormData;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enums\TermSlug;
use App\Exceptions\ApplicationException;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\BalloonRepaymentIntent;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRequirement;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanTermSuitability;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\PurposeOfApplication;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RefinancePurpose;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RepaymentImpact;
use App\Lenders\Integrations\Pepper\Enum\RiskTier;
use App\Lenders\Integrations\Pepper\Enum\SubmissionTarget;
use App\Lenders\Integrations\Pepper\Support as Pepper;
use App\Models\Application\Application;
use App\Models\Application\Term;
use App\Nodifi\Enum\Values\SaleType;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PepperConsumerData extends LenderSpecificFormData
{
    public string $terms;

    public function __construct(
        public string $lenderNotes,
        public string $accountName,
        public string $accountBsb,
        public string $accountNumber,

        public ?SubmissionTarget $submissionTarget,
        public ?RiskTier $riskTier,

        public PurposeOfApplication $whatIsThePurposeOfThisApplication,
        public ?LoanTermSuitability $whyDoesThisLoanTermSuitYourRequirements,
        public string $whyDoesThisLoanTermSuitYourRequirementsOther,
        /** @var \App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRequirement[] $whatAreYouLookingForInYourLoan */
        public array $whatAreYouLookingForInYourLoan,
        public ?bool $anyForeseeableChangesImpactingLoanRepayment,
        public ?RepaymentImpact $whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan,
        public string $howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange,
        public ?bool $areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm,
        public ?bool $doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan,
        public ?BalloonRepaymentIntent $whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment,
        public bool $displayRefinancingQuestions,
        public bool $displayIncreaseInLoanAmountForFinancingCostOfInsurance,
        public bool $displayBalloonPaymentQuestions,
        public bool $displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan,
        public ?RefinancePurpose $whyAreYouLookingAtRefinancing,
        public string $whyAreYouLookingAtRefinancingOther,
        public ?bool $isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan,
        public ?LoanRepaymentMethod $howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore,
        public string $howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther,

        public bool $hasAcceptedTerms,

        /** @var \App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer\PepperConsumerPersonData[] $people */
        public array $people,

        #[LiteralTypeScriptType('"'.LenderSpecificForm::PepperConsumer->value.'"')]
        public LenderSpecificForm $form = LenderSpecificForm::PepperConsumer,
    ) {
        $this->terms = Term::forSlug(TermSlug::PepperBrokerDeclaration001)
            ->firstOrFail()
            ->content ?: '';
    }

    public static function fromApplication(Application $application): self
    {
        $application->load([
            'people.parentParts.kind',
            'people.incomes',
        ]);

        $primaryPerson = $application->primaryApplicant() ?: throw ApplicationException::noPrimaryApplicant($application);

        $secondaryPerson = $application->secondaryPerson();

        return new self(
            lenderNotes: $application->loan?->submission_comments ?: '',
            accountName: $application->loan?->bank_account_name ?: '',
            accountBsb: $application->loan?->bank_bsb_number ?: '',
            accountNumber: $application->loan?->bank_account_number ?: '',

            submissionTarget: filled($application->loan?->lender?->pepper->submissionRequired)
                ? SubmissionTarget::fromSubmissionRequired($application->loan->lender->pepper->submissionRequired)
                : null,
            riskTier: RiskTier::tryFromNull($application->loan?->lender_pepper_risk_tier),

            whatIsThePurposeOfThisApplication: PurposeOfApplication::fromApplication($application),
            whyDoesThisLoanTermSuitYourRequirements: LoanTermSuitability::tryFromNull($primaryPerson->lender_pepper_term_suit),
            whyDoesThisLoanTermSuitYourRequirementsOther: $primaryPerson->lender_pepper_term_suit_details ?: '',
            whatAreYouLookingForInYourLoan: collect($primaryPerson->lender_pepper_loan_looking_for)
                ->map(LoanRequirement::tryFromNull(...))
                ->filter()
                ->values()
                ->all(),
            anyForeseeableChangesImpactingLoanRepayment: new Pepper\Application($application)->anyForeseeableChangesImpactingLoanRepayment(),
            whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan: RepaymentImpact::tryFromNull($primaryPerson->lender_pepper_change_expected),
            howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange: $primaryPerson->lender_pepper_loan_repayment_after_change ?: '',
            areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm: filled($primaryPerson->lender_pepper_increase_loan_amount)
                ? (bool) $primaryPerson->lender_pepper_increase_loan_amount
                : null,
            doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan: filled($primaryPerson->lender_pepper_is_balloon_payment)
                ? (bool) $primaryPerson->lender_pepper_is_balloon_payment
                : null,
            whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment: BalloonRepaymentIntent::tryFromNull($primaryPerson->lender_pepper_balloon_payment),
            displayRefinancingQuestions: (bool) SaleType::tryFromNull($application->loan?->sale_type)?->isRefinance(),
            displayIncreaseInLoanAmountForFinancingCostOfInsurance: $application->policies->contains->is_financed,
            displayBalloonPaymentQuestions: (bool) $application->loan?->actual_balloon,
            displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan: new Pepper\Application($application)->requiresRetirementDisclaimer(),
            whyAreYouLookingAtRefinancing: RefinancePurpose::tryFromNull($primaryPerson->lender_pepper_reduced_payment),
            whyAreYouLookingAtRefinancingOther: $primaryPerson->lender_pepper_detailed_reason_for_refinance ?: '',
            isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan: filled($primaryPerson->lender_pepper_is_planning_to_retire)
                ? (bool) $primaryPerson->lender_pepper_is_planning_to_retire
                : null,
            howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore: LoanRepaymentMethod::tryFromNull($primaryPerson->lender_pepper_response),
            howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther: $primaryPerson->lender_pepper_details ?: '',

            people: collect([$primaryPerson, $secondaryPerson])
                ->filter()
                ->filter->isApplicant()
                ->map(PepperConsumerPersonData::fromPerson(...))
                ->values()
                ->all(),

            hasAcceptedTerms: $application
                ->commitments
                ->contains->hasTerm(TermSlug::PepperBrokerDeclaration001)
        );
    }
}
