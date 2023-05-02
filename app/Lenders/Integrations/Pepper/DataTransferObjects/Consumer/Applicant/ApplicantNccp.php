<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp\HowTheApplicantProposeToRepayTheLoan;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\BalloonRepaymentIntent;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRequirement;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanTermSuitability;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\PurposeOfApplication;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RefinancePurpose;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RepaymentImpact;
use App\Models\Application\Person;

class ApplicantNccp extends DataTransferObject
{
    public ?PurposeOfApplication $whatIsThePurposeOfThisApplication;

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

    public ?string $detailedReasonForReinancing;

    public bool $isApplicantPlanningToRetireBeforeLoanCompletion;

    public ?HowTheApplicantProposeToRepayTheLoan $howTheApplicantProposeToRepayTheLoan;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'whatIsThePurposeOfThisApplication' => PurposeOfApplication::tryFrom($parameters['whatIsThePurposeOfThisApplication'] ?? null),
            'whyDoesThisLoanTermSuitYourRequirements' => $suitability = LoanTermSuitability::tryFrom($parameters['whyDoesThisLoanTermSuitYourRequirements'] ?? null),
            'whyDoesThisLoanTermSuitYourRequirementsDetails' => $suitability?->equals(LoanTermSuitability::other())
                ? $parameters['whyDoesThisLoanTermSuitYourRequirementsDetails']
                : null,
            'whatAreYouLookingForInYourLoan' => array_map(
                fn ($value) => LoanRequirement::from($value),
                $parameters['whatAreYouLookingForInYourLoan'] ?? []
            ),
            'typeOfChangeExpected' => $parameters['anyForeseeableChangesImpactingLoanRepayment']
                ? RepaymentImpact::from($parameters['typeOfChangeExpected'])
                : null,
            'howApplicantIntendToDoLoanRepaymentAfterChange' => $parameters['anyForeseeableChangesImpactingLoanRepayment']
                ? $parameters['howApplicantIntendToDoLoanRepaymentAfterChange'] ?? null
                : null,
            'whatToDoWithBalloonPaymentAtTheEndOfTheLoanTerm' => $parameters['balloonPaymentAtTheEndOfTheLoan']
                ? BalloonRepaymentIntent::tryFrom($parameters['whatToDoWithBalloonPaymentAtTheEndOfTheLoanTerm'])
                : null,
            'whyAreYouLookingAtRefinancing' => RefinancePurpose::tryFrom($parameters['whyAreYouLookingAtRefinancing'] ?? null),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new static([
            'whatIsThePurposeOfThisApplication' => $person->lender_pepper_purpose,
            'whyDoesThisLoanTermSuitYourRequirements' => $person->lender_pepper_term_suit,
            'whyDoesThisLoanTermSuitYourRequirementsDetails' => $person->lender_pepper_term_suit_details,
            'whatAreYouLookingForInYourLoan' => $person->lender_pepper_loan_looking_for,
            'anyForeseeableChangesImpactingLoanRepayment' => boolval($person->lender_pepper_foreseeable_change),
            'typeOfChangeExpected' => $person->lender_pepper_change_expected,
            'howApplicantIntendToDoLoanRepaymentAfterChange' => $person->lender_pepper_loan_repayment_after_change,
            'increaseInLoanAmountForFinancingCostOfInsurance' => boolval($person->lender_pepper_increase_loan_amount),
            'balloonPaymentAtTheEndOfTheLoan' => boolval($person->lender_pepper_is_balloon_payment),
            'whatToDoWithBalloonPaymentAtTheEndOfTheLoanTerm' => $person->lender_pepper_balloon_payment,
            'whyAreYouLookingAtRefinancing' => $person->lender_pepper_reduced_payment,
            'detailedReasonForReinancing' => $person->lender_pepper_detailed_reason_for_refinance,
            'isApplicantPlanningToRetireBeforeLoanCompletion' => boolval($person->lender_pepper_is_planning_to_retire),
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
