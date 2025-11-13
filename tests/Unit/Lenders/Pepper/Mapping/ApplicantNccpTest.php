<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\BalloonRepaymentIntent;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRequirement;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanTermSuitability;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\PurposeOfApplication;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RefinancePurpose;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RepaymentImpact;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('maps the fields when they are populated', function () {
    $application = Application::factory()
        ->withBid([
            'has_changing_circumstances' => true,
        ])
        ->owned()
        ->consumerIndividualNbs()
        ->create();

    $application->owner->userSetting->update([
        'bid' => true,
    ]);

    $application->primaryApplicant()->update([
        'lender_pepper_term_suit' => LoanTermSuitability::maximumTimeMinimumRepayment()->value,
        'lender_pepper_term_suit_details' => 'lorem ipsum',
        'lender_pepper_loan_looking_for' => [
            LoanRequirement::baloonRepayment()->value,
            LoanRequirement::earlyRepayment()->value,
        ],
        'lender_pepper_change_expected' => RepaymentImpact::changeToFamilySituation()->value,
        'lender_pepper_loan_repayment_after_change' => 'How the applicant expects to do this.',
        'lender_pepper_increase_loan_amount' => true,
        'lender_pepper_is_balloon_payment' => true,
        'lender_pepper_balloon_payment' => BalloonRepaymentIntent::payout()->value,
        'lender_pepper_is_planning_to_retire' => true,
        'lender_pepper_response' => LoanRepaymentMethod::pension()->value,
        'lender_pepper_details' => 'More details about how the applicant proposes to repay the loan if they retire.',
        'lender_pepper_reduced_payment' => RefinancePurpose::dissatisfiedWithExisting()->value,
        'lender_pepper_detailed_reason_for_refinance' => 'Other refinance purpose.',
    ]);

    expect(ApplicantNccp::fromModel($application->refresh())->toArray())
        ->whatIsThePurposeOfThisApplication->toBe(PurposeOfApplication::purchaseTheAsset()->value)
        ->whyDoesThisLoanTermSuitYourRequirements->toBe(LoanTermSuitability::maximumTimeMinimumRepayment()->value)
        ->whyDoesThisLoanTermSuitYourRequirementsDetails->toBeNull()
        ->whatAreYouLookingForInYourLoan->toBe([
            LoanRequirement::baloonRepayment()->value,
            LoanRequirement::earlyRepayment()->value,
        ])
        ->anyForeseeableChangesImpactingLoanRepayment->toBeTrue()
        ->typeOfChangeExpected->toBe(RepaymentImpact::changeToFamilySituation()->value)
        ->howApplicantIntendToDoLoanRepaymentAfterChange->toBeNull()
        ->increaseInLoanAmountForFinancingCostOfInsurance->toBeTrue()
        ->balloonPaymentAtTheEndOfTheLoan->toBeTrue()
        ->whatToDoWithBalloonPaymentAtTheEndOfTheLoanTerm->toBe(BalloonRepaymentIntent::payout()->value)
        ->isApplicantPlanningToRetireBeforeLoanCompletion->toBeTrue()
        ->howTheApplicantProposeToRepayTheLoan->response->toBe(LoanRepaymentMethod::pension()->value)
        ->howTheApplicantProposeToRepayTheLoan->details->toBeNull()
        ->whyAreYouLookingAtRefinancing->toBe(RefinancePurpose::dissatisfiedWithExisting()->value)
        ->detailedReasonForRefinancing->toBe('Other refinance purpose.');
});

it('maps "other" fields when required', function () {
    $application = Application::factory()
        ->withBid([
            'has_changing_circumstances' => true,
        ])
        ->owned()
        ->consumerIndividualNbs()
        ->create();

    $application->owner->userSetting->update([
        'bid' => true,
    ]);

    $application->primaryApplicant()->update([
        'lender_pepper_term_suit' => LoanTermSuitability::other()->value,
        'lender_pepper_term_suit_details' => 'reason 1',
        'lender_pepper_change_expected' => RepaymentImpact::other()->value,
        'lender_pepper_loan_repayment_after_change' => 'reason 2',
        'lender_pepper_is_planning_to_retire' => true,
        'lender_pepper_response' => LoanRepaymentMethod::other()->value,
        'lender_pepper_details' => 'reason 3',
        'lender_pepper_reduced_payment' => RefinancePurpose::other()->value,
        'lender_pepper_detailed_reason_for_refinance' => 'reason 4',
    ]);

    expect(ApplicantNccp::fromModel($application->refresh())->toArray())
        ->whyDoesThisLoanTermSuitYourRequirements->toBe(LoanTermSuitability::other()->value)
        ->whyDoesThisLoanTermSuitYourRequirementsDetails->toBe('reason 1')
        ->anyForeseeableChangesImpactingLoanRepayment->toBeTrue()
        ->typeOfChangeExpected->toBe(RepaymentImpact::other()->value)
        ->howApplicantIntendToDoLoanRepaymentAfterChange->toBe('reason 2')
        ->isApplicantPlanningToRetireBeforeLoanCompletion->toBeTrue()
        ->howTheApplicantProposeToRepayTheLoan->response->toBe(LoanRepaymentMethod::other()->value)
        ->howTheApplicantProposeToRepayTheLoan->details->toBe('reason 3')
        ->whyAreYouLookingAtRefinancing->toBe(RefinancePurpose::other()->value)
        ->detailedReasonForRefinancing->toBe('reason 4');
});

it('does not map the type of change expected when no change is expected', function () {
    $application = Application::factory()
        ->withBid([
            'has_changing_circumstances' => true,
        ])
        ->owned()
        ->consumerIndividualNbs()
        ->create();

    $application->owner->userSetting->update([
        'bid' => false,
    ]);

    $application->primaryApplicant()->update([
        'lender_pepper_change_expected' => RepaymentImpact::other()->value,
        'lender_pepper_loan_repayment_after_change' => 'reason 2',
    ]);

    expect(ApplicantNccp::fromModel($application->refresh())->toArray())
        ->anyForeseeableChangesImpactingLoanRepayment->toBeFalse()
        ->typeOfChangeExpected->toBeNull()
        ->howApplicantIntendToDoLoanRepaymentAfterChange->toBeNull();
});

it('maps the foreseeable changes field from bid', function () {
    $application = Application::factory()
        ->withBid([
            'has_changing_circumstances' => true,
        ])
        ->has(CreditProposalDisclosure::factory()->state([
            'has_changing_circumstances' => false,
        ]))
        ->owned()
        ->consumerIndividualNbs()
        ->create();

    $application->owner->userSetting->update([
        'bid' => true,
    ]);

    expect(ApplicantNccp::fromModel($application->refresh())->toArray())
        ->anyForeseeableChangesImpactingLoanRepayment->toBeTrue();
});

it('maps the forseeable changes field from cpd', function () {
    $application = Application::factory()
        ->withBid([
            'has_changing_circumstances' => true,
        ])
        ->has(CreditProposalDisclosure::factory()->state([
            'has_changing_circumstances' => false,
        ]))
        ->owned()
        ->consumerIndividualNbs()
        ->create();

    $application->owner->userSetting->update([
        'bid' => false,
    ]);

    expect(ApplicantNccp::fromModel($application->refresh())->toArray())
        ->anyForeseeableChangesImpactingLoanRepayment->toBeFalse();
});

it('maps from null values', function () {
    $application = Application::factory()
        ->withBid([
            'has_changing_circumstances' => true,
        ])
        ->owned()
        ->consumerIndividualNbs()
        ->create();

    $application->owner->userSetting->update([
        'bid' => true,
    ]);

    $application->primaryApplicant()->update([
        'lender_pepper_term_suit' => null,
        'lender_pepper_term_suit_details' => null,
        'lender_pepper_loan_looking_for' => null,
        'lender_pepper_change_expected' => null,
        'lender_pepper_loan_repayment_after_change' => null,
        'lender_pepper_increase_loan_amount' => false,
        'lender_pepper_is_balloon_payment' => false,
        'lender_pepper_balloon_payment' => null,
        'lender_pepper_is_planning_to_retire' => false,
        'lender_pepper_response' => null,
        'lender_pepper_details' => null,
        'lender_pepper_reduced_payment' => null,
        'lender_pepper_detailed_reason_for_refinance' => null,
    ]);

    expect(ApplicantNccp::fromModel($application->refresh())->toArray())
        ->whatIsThePurposeOfThisApplication->toBe(PurposeOfApplication::purchaseTheAsset()->value)
        ->whyDoesThisLoanTermSuitYourRequirements->toBeNull()
        ->whyDoesThisLoanTermSuitYourRequirementsDetails->toBeNull()
        ->whatAreYouLookingForInYourLoan->toBe([])
        ->anyForeseeableChangesImpactingLoanRepayment->toBeTrue()
        ->typeOfChangeExpected->toBeNull()
        ->howApplicantIntendToDoLoanRepaymentAfterChange->toBeNull()
        ->increaseInLoanAmountForFinancingCostOfInsurance->toBeFalse()
        ->balloonPaymentAtTheEndOfTheLoan->toBeFalse()
        ->whatToDoWithBalloonPaymentAtTheEndOfTheLoanTerm->toBeNull()
        ->isApplicantPlanningToRetireBeforeLoanCompletion->toBeFalse()
        ->howTheApplicantProposeToRepayTheLoan->response->toBeNull()
        ->howTheApplicantProposeToRepayTheLoan->details->toBeNull()
        ->whyAreYouLookingAtRefinancing->toBeNull()
        ->detailedReasonForRefinancing->toBeNull();
});
