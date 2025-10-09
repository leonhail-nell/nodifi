<?php

declare(strict_types=1);

namespace Tests\Feature\Enablement\DirectIntegrations\LenderSpecifics;

use App\Actions\Applications\CommitToTerm;
use App\Enablement\DirectIntegrations\LenderSpecifics\PepperConsumer;
use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\BalloonRepaymentIntent;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRequirement;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanTermSuitability;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RefinancePurpose;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RepaymentImpact;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\Occupation;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Lenders\Integrations\Pepper\Enum\RiskTier;
use App\Lenders\Integrations\Pepper\Enum\SubmissionTarget;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

function pepperConsumerApplication(): Application
{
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

    $application->loan->update([
        'submission_comments' => '<h1>Test</h1>',
        'bank_account_name' => 'Testy Test',
        'bank_bsb_number' => '123-456',
        'bank_account_number' => '123456789',
        'lender_pepper_risk_tier' => RiskTier::B()->value,
        'lender' => [
            'pepper' => [
                'submissionRequired' => true,
            ],
        ],
    ]);

    $application->primaryApplicant()->update([
        'first_name' => 'Foo',
        'middle_name' => 'Bar',
        'last_name' => 'Baz',
        'email' => 'foo@bar.baz',
        'mobile_phone' => '0400000000',
        'lender_pepper_term_suit' => LoanTermSuitability::maximumTimeMinimumRepayment()->value,
        'lender_pepper_term_suit_details' => 'I should be saved even if "other" is not selected.',
        'lender_pepper_loan_looking_for' => [
            LoanRequirement::baloonRepayment()->value,
            LoanRequirement::earlyRepayment()->value,
        ],
        'lender_pepper_foreseeable_change' => true,
        'lender_pepper_change_expected' => RepaymentImpact::other()->value,
        'lender_pepper_loan_repayment_after_change' => 'How the applicant expects to do this.',
        'lender_pepper_increase_loan_amount' => true,
        'lender_pepper_is_balloon_payment' => true,
        'lender_pepper_balloon_payment' => BalloonRepaymentIntent::payout()->value,
        'lender_pepper_is_planning_to_retire' => true,
        'lender_pepper_response' => LoanRepaymentMethod::other()->value,
        'lender_pepper_details' => 'More details about how the applicant proposes to repay the loan if they retire.',
        'lender_pepper_reduced_payment' => RefinancePurpose::dissatisfiedWithExisting()->value,
        'lender_pepper_detailed_reason_for_refinance' => 'Other refinance purpose.',
        'lender_pepper_residency' => ResidencyStatus::citizen()->value,
    ]);

    $application->primaryApplicant()->incomes()->save(Income::factory()->create([
        'kind_id' => Kinds\Income::PAYGEmployment(),
        'job_title' => 'My Job',
        'employer_name' => 'Bob the Boss',
        'lender_pepper_occupation' => Occupation::AquacultureFarmer->value,
        'lender_pepper_industry' => IndustryType::AgricultureForestryAndFishing->value,
    ]));

    $application->secondaryPerson()->update([
        'lender_pepper_residency' => ResidencyStatus::citizen()->value,
    ]);

    $application
        ->users()
        ->save($application->owner);

    app(CommitToTerm::class)->__invoke(
        application: $application,
        committer: $application->owner,
        committed: $application->owner,
        termSlug: TermSlug::PepperBrokerDeclaration001,
    );

    app(CommitToTerm::class)->__invoke(
        application: $application,
        committer: $application->owner,
        committed: $application->primaryApplicant(),
        termSlug: TermSlug::PepperPrivacy001,
    );

    app(CommitToTerm::class)->__invoke(
        application: $application,
        committer: $application->owner,
        committed: $application->secondaryPerson(),
        termSlug: TermSlug::PepperPrivacy001,
    );

    return $application;
}

it('returns lender-specific data', function () {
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

    $application->loan->update([
        'submission_comments' => '<h1>Test</h1>',
        'bank_account_name' => 'Testy Test',
        'bank_bsb_number' => '123-456',
        'bank_account_number' => '1234 5678 9',
        'lender_pepper_risk_tier' => RiskTier::B()->value,
        'lender' => [
            'pepper' => [
                'submissionRequired' => true,
            ],
        ],
    ]);

    $application->primaryApplicant()->update([
        'first_name' => 'Foo',
        'middle_name' => 'Bar',
        'last_name' => 'Baz',
        'email' => 'foo@bar.baz',
        'mobile_phone' => '0400000000',
        'lender_pepper_term_suit' => LoanTermSuitability::maximumTimeMinimumRepayment()->value,
        'lender_pepper_term_suit_details' => 'I should be saved even if "other" is not selected.',
        'lender_pepper_loan_looking_for' => [
            LoanRequirement::baloonRepayment()->value,
            LoanRequirement::earlyRepayment()->value,
        ],
        'lender_pepper_foreseeable_change' => true,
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
        'lender_pepper_residency' => ResidencyStatus::citizen()->value,
    ]);

    $income = $application->primaryApplicant()->incomes()->save(Income::factory()->create([
        'kind_id' => Kinds\Income::PAYGEmployment(),
        'job_title' => 'My Job',
        'employer_name' => 'Bob the Boss',
        'lender_pepper_occupation' => Occupation::AquacultureFarmer->value,
        'lender_pepper_industry' => IndustryType::AgricultureForestryAndFishing->value,
    ]));

    $application->secondaryPerson()->update([
        'lender_pepper_residency' => null,
    ]);

    $application
        ->users()
        ->save($application->owner);

    app(CommitToTerm::class)->__invoke(
        application: $application,
        committer: $application->owner,
        committed: $application->owner,
        termSlug: TermSlug::PepperBrokerDeclaration001,
    );

    app(CommitToTerm::class)->__invoke(
        application: $application,
        committer: $application->owner,
        committed: $application->primaryApplicant(),
        termSlug: TermSlug::PepperPrivacy001,
    );

    expect(app(PepperConsumer::class)->data($application->refresh()))
        // General details.
        ->lenderNotes->toBe('<h1>Test</h1>')
        ->accountName->toBe('Testy Test')
        ->accountBsb->toBe('123-456')
        ->accountNumber->toBe('1234 5678 9')

        // Loan details.
        ->riskTier->toBe(RiskTier::B())
        ->submissionTarget->toBe(SubmissionTarget::Credit)

        // NCCP details.
        ->whyDoesThisLoanTermSuitYourRequirements->toBe(LoanTermSuitability::maximumTimeMinimumRepayment())
        ->whyDoesThisLoanTermSuitYourRequirementsOther->toBe('I should be saved even if "other" is not selected.')
        ->whatAreYouLookingForInYourLoan->toBe([
            LoanRequirement::baloonRepayment(),
            LoanRequirement::earlyRepayment(),
        ])
        ->anyForeseeableChangesImpactingLoanRepayment->toBeTrue()
        ->whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan->toBe(RepaymentImpact::changeToFamilySituation())
        ->howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange->toBe('How the applicant expects to do this.')
        ->areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm->toBeTrue()
        ->doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan->toBeTrue()
        ->whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment->toBe(BalloonRepaymentIntent::payout())
        ->displayRefinancingQuestions->toBeFalse()
        ->whyAreYouLookingAtRefinancing->toBe(RefinancePurpose::dissatisfiedWithExisting())
        ->whyAreYouLookingAtRefinancingOther->toBe('Other refinance purpose.')
        ->isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan->toBeTrue()
        ->howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore->toBe(LoanRepaymentMethod::pension())
        ->howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther->toBe('More details about how the applicant proposes to repay the loan if they retire.')

        // People details.
        ->people->toHaveCount(2)
        ->people->{0}->id->toBe($application->primaryApplicant()->id)
        ->people->{0}->name->toBe('Foo Bar Baz')
        ->people->{0}->email->toBe('foo@bar.baz')
        ->people->{0}->mobileNumber->toBe('0400 000 000')
        ->people->{0}->residencyStatus->toBe(ResidencyStatus::citizen())
        ->people->{0}->terms->toContain('I confirm that a Privacy consent form')
        ->people->{0}->hasAcceptedTerms->toBeTrue()
        ->people->{0}->incomes->toHaveCount(1)
        ->people->{0}->incomes->{0}->id->toBe($income->id)
        ->people->{0}->incomes->{0}->jobTitle->toBe('My Job')
        ->people->{0}->incomes->{0}->employerName->toBe('Bob the Boss')
        ->people->{0}->incomes->{0}->occupation->toBe(Occupation::AquacultureFarmer)
        ->people->{0}->incomes->{0}->industry->toBe(IndustryType::AgricultureForestryAndFishing)
        ->people->{1}->residencyStatus->toBeNull()
        ->people->{1}->terms->toContain('I confirm that a Privacy consent form')
        ->people->{1}->hasAcceptedTerms->toBeFalse()
        ->people->{1}->incomes->toHaveCount(0)

        // Terms and conditions.
        ->terms->toContain('By completing and submitting the application on behalf of the applicant')
        ->hasAcceptedTerms->toBeTrue();
});

it('resolves lender-specific data for an empty application', function () {
    $application = Application::factory()->create();

    expect(app(PepperConsumer::class)->data($application->refresh()))
        // General details.
        ->lenderNotes->toBe('')
        ->accountName->toBe('')
        ->accountBsb->toBe('')
        ->accountNumber->toBe('')

        // Loan details.
        ->riskTier->toBeNull()
        ->submissionTarget->toBeNull()

        // NCCP details.
        ->whyDoesThisLoanTermSuitYourRequirements->toBeNull()
        ->whyDoesThisLoanTermSuitYourRequirementsOther->toBe('')
        ->whatAreYouLookingForInYourLoan->toBe([])
        ->anyForeseeableChangesImpactingLoanRepayment->toBeNull()
        ->whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan->toBeNull()
        ->howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange->toBe('')
        ->areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm->toBeNull()
        ->doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan->toBeNull()
        ->whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment->toBeNull()
        ->displayRefinancingQuestions->toBeFalse()
        ->whyAreYouLookingAtRefinancing->toBeNull()
        ->whyAreYouLookingAtRefinancingOther->toBe('')
        ->isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan->toBeNull()
        ->howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore->toBeNull()
        ->howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther->toBe('')

        // People details.
        ->people->toHaveCount(0)

        // Terms and conditions.
        ->terms->toContain('By completing and submitting the application on behalf of the applicant')
        ->hasAcceptedTerms->toBeFalse();
});

it('runs the lender-specific data specification on a valid application', function () {
    $messages = (app(PepperConsumer::class)->specification(pepperConsumerApplication()))->run();

    expect($messages)->toBeEmpty();
});

it('runs the lender-specific data specification when bank details are invalid', function () {
    $application = pepperConsumerApplication();

    $application->loan->update([
        'bank_account_name' => '%^&&^%&',
        'bank_bsb_number' => '123456',
        'bank_account_number' => '1234 5678 9',
    ]);

    $messages = (app(PepperConsumer::class)->specification($application))->run();

    expect($messages)->not->toBeEmpty();
});
