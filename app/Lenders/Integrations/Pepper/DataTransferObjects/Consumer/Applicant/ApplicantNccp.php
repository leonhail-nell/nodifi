<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Exceptions\ApplicationException;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp\HowTheApplicantProposeToRepayTheLoan;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\BalloonRepaymentIntent;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRequirement;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanTermSuitability;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\PurposeOfApplication;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RefinancePurpose;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RepaymentImpact;
use App\Lenders\Integrations\Pepper\Support as Pepper;
use App\Models\Application\Application;

class ApplicantNccp extends DataTransferObject
{
    public PurposeOfApplication $whatIsThePurposeOfThisApplication;

    public ?LoanTermSuitability $whyDoesThisLoanTermSuitYourRequirements;

    public ?string $whyDoesThisLoanTermSuitYourRequirementsDetails;

    /** @var \App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRequirement[] */
    public array $whatAreYouLookingForInYourLoan;

    public bool $anyForeseeableChangesImpactingLoanRepayment;

    public ?RepaymentImpact $typeOfChangeExpected;

    public ?string $howApplicantIntendToDoLoanRepaymentAfterChange;

    public bool $increaseInLoanAmountForFinancingCostOfInsurance;

    public bool $balloonPaymentAtTheEndOfTheLoan;

    public ?BalloonRepaymentIntent $whatToDoWithBalloonPaymentAtTheEndOfTheLoanTerm;

    public ?RefinancePurpose $whyAreYouLookingAtRefinancing;

    public ?string $detailedReasonForRefinancing;

    public ?bool $isApplicantPlanningToRetireBeforeLoanCompletion;

    public ?HowTheApplicantProposeToRepayTheLoan $howTheApplicantProposeToRepayTheLoan;

    public static function fromModel(Application $application): self
    {
        $person = $application->primaryApplicant() ?: throw ApplicationException::noPrimaryApplicant($application);

        $refinancePurpose = RefinancePurpose::tryFromNull($person->lender_pepper_reduced_payment);

        $anyForeseeableChangesImpactingLoanRepayment = new Pepper\Application($application)->anyForeseeableChangesImpactingLoanRepayment();

        $typeOfChangeExpected = $anyForeseeableChangesImpactingLoanRepayment
            ? RepaymentImpact::tryFromNull($person->lender_pepper_change_expected)
            : null;

        return new self([
            'whatIsThePurposeOfThisApplication' => PurposeOfApplication::fromApplication($application),
            'whyDoesThisLoanTermSuitYourRequirements' => $suitability = LoanTermSuitability::tryFromNull($person->lender_pepper_term_suit),
            'whyDoesThisLoanTermSuitYourRequirementsDetails' => $suitability?->isOther()
                ? ($person->lender_pepper_term_suit_details ?: '')
                : null,
            'whatAreYouLookingForInYourLoan' => collect($person->lender_pepper_loan_looking_for)
                ->map(LoanRequirement::tryFromNull(...))
                ->filter()
                ->values()
                ->all(),
            'anyForeseeableChangesImpactingLoanRepayment' => (bool) $anyForeseeableChangesImpactingLoanRepayment,
            'typeOfChangeExpected' => $typeOfChangeExpected,
            'howApplicantIntendToDoLoanRepaymentAfterChange' => $typeOfChangeExpected?->isOther()
                ? $person->lender_pepper_loan_repayment_after_change
                : null,
            'increaseInLoanAmountForFinancingCostOfInsurance' => (bool) ($person->lender_pepper_increase_loan_amount),
            'balloonPaymentAtTheEndOfTheLoan' => (bool) ($person->lender_pepper_is_balloon_payment),
            'whatToDoWithBalloonPaymentAtTheEndOfTheLoanTerm' => BalloonRepaymentIntent::tryFromNull($person->lender_pepper_balloon_payment),
            'whyAreYouLookingAtRefinancing' => $refinancePurpose,
            'detailedReasonForRefinancing' => $refinancePurpose?->isOther()
                ? $person->lender_pepper_detailed_reason_for_refinance
                : null,
            'isApplicantPlanningToRetireBeforeLoanCompletion' => filled($person->lender_pepper_is_planning_to_retire)
                ? (bool) $person->lender_pepper_is_planning_to_retire
                : null,
            'howTheApplicantProposeToRepayTheLoan' => HowTheApplicantProposeToRepayTheLoan::fromModel($person),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'anyForeseeableChangesImpactingLoanRepayment',
            'increaseInLoanAmountForFinancingCostOfInsurance',
            'balloonPaymentAtTheEndOfTheLoan',
            'isApplicantPlanningToRetireBeforeLoanCompletion',
        ]), [
            'whatAreYouLookingForInYourLoan' => array_of_strings($this->whatAreYouLookingForInYourLoan),
        ]);
    }
}
