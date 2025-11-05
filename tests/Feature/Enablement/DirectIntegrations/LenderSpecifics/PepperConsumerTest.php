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
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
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
        'application_id' => $application->id,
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
        'actual_balloon' => 12,
    ]);

    $application->primaryApplicant()->update([
        'first_name' => 'Foo',
        'middle_name' => 'Bar',
        'last_name' => 'Baz',
        'email' => 'foo@bar.baz',
        'date_of_birth' => '1900-10-06',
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

    $income = $application->primaryApplicant()->incomes()->save(Income::factory()->current()->create([
        'kind_id' => Kinds\Income::PAYGEmployment(),
        'job_title' => 'My Job',
        'employer_name' => 'Bob the Boss',
        'lender_pepper_occupation' => Occupation::AquacultureFarmer->value,
        'lender_pepper_industry' => IndustryType::AgricultureForestryAndFishing->value,
    ]));

    $application->secondaryPerson()->update([
        'lender_pepper_residency' => null,
    ]);

    $application->purchases()->save(Purchase::factory()->create([
        'kind_id' => (string) PurchaseKind::insurance(),
        'purchase_price' => 1200,
        'description' => 'test',
        'required_loan_amount' => 1200,
        'vendor_name' => 'AAI - GIO',
        'is_financed' => 1,
    ]));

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
        ->displayIncreaseInLoanAmountForFinancingCostOfInsurance->toBeTrue()
        ->displayBalloonPaymentQuestions->toBeTrue()
        ->displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan->toBeTrue()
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
        ->displayIncreaseInLoanAmountForFinancingCostOfInsurance->toBeFalse()
        ->displayBalloonPaymentQuestions->toBeFalse()
        ->displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan->toBeFalse()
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

it('saves lender-specific data', function () {
    $application = pepperConsumerApplication();

    $request = Request::create('', Request::METHOD_POST, [
        'lenderNotes' => 'Updated submission comments',
        'accountName' => 'Updated account name',
        'accountNumber' => 'Updated account number',
        'accountBsb' => 'Updated account BSB',
        'riskTier' => RiskTier::C()->value,
        'submissionTarget' => SubmissionTarget::Draft->value,
        'hasAcceptedTerms' => true,
        'whyDoesThisLoanTermSuitYourRequirements' => LoanTermSuitability::fastRepayment()->value,
        'whyDoesThisLoanTermSuitYourRequirementsOther' => 'Updated loan term suitability details',
        'whatAreYouLookingForInYourLoan' => [
            LoanRequirement::additionalRepayments()->value,
            LoanRequirement::baloonRepayment()->value,
        ],
        'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan' => RepaymentImpact::extendedUnpaidLeave()->value,
        'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange' => 'Updated how the applicant intends to make repayments after the change',
        'areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm' => true,
        'doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan' => false,
        'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment' => BalloonRepaymentIntent::payout()->value,
        'whyAreYouLookingAtRefinancing' => RefinancePurpose::dissatisfiedWithExisting()->value,
        'whyAreYouLookingAtRefinancingOther' => 'Updated refinancing reason',
        'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan' => false,
        'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore' => LoanRepaymentMethod::incomeFromOtherInvestments()->value,
        'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther' => 'Updated retiring reason',
        'people' => [
            [
                'id' => $application->primaryApplicant()->id,
                'residencyStatus' => ResidencyStatus::pr()->value,
                'hasAcceptedTerms' => true,
                'incomes' => [
                    [
                        'id' => $application->primaryApplicant()->incomes->first()->id,
                        'occupation' => Occupation::BreweryWorker->value,
                        'industry' => IndustryType::ArtsAndRecreationServices->value,
                    ],
                ],
            ],
            [
                'id' => $application->secondaryPerson()->id,
                'residencyStatus' => ResidencyStatus::citizen()->value,
                'hasAcceptedTerms' => false,
                'incomes' => [],
            ],
        ],
    ])->setUserResolver(fn () => $application->owner);

    app(PepperConsumer::class)->save($request, $application);

    expect($application->refresh())
        ->loan->submission_comments->toBe('Updated submission comments')
        ->loan->bank_account_name->toBe('Updated account name')
        ->loan->bank_account_number->toBe('Updated account number')
        ->loan->bank_bsb_number->toBe('Updated account BSB')
        ->loan->lender_pepper_risk_tier->toBe(RiskTier::C()->value)
        ->loan->lender->pepper->submissionRequired->toBeFalse();

    expect($application->primaryApplicant())
        ->lender_pepper_term_suit->toBe(LoanTermSuitability::fastRepayment()->value)
        ->lender_pepper_term_suit_details->toBe('Updated loan term suitability details')
        ->lender_pepper_loan_looking_for->toBe([
            LoanRequirement::additionalRepayments()->value,
            LoanRequirement::baloonRepayment()->value,
        ])
        ->lender_pepper_change_expected->toBe(RepaymentImpact::extendedUnpaidLeave()->value)
        ->lender_pepper_loan_repayment_after_change->toBe('Updated how the applicant intends to make repayments after the change')
        ->lender_pepper_increase_loan_amount->toBe(1)
        ->lender_pepper_is_balloon_payment->toBe(0)
        ->lender_pepper_balloon_payment->toBe(BalloonRepaymentIntent::payout()->value)
        ->lender_pepper_reduced_payment->toBe(RefinancePurpose::dissatisfiedWithExisting()->value)
        ->lender_pepper_detailed_reason_for_refinance->toBe('Updated refinancing reason')
        ->lender_pepper_is_planning_to_retire->toBe(0)
        ->lender_pepper_response->toBe(LoanRepaymentMethod::incomeFromOtherInvestments()->value)
        ->lender_pepper_details->toBe('Updated retiring reason');

    expect($application->commitments->first->hasTerm(TermSlug::PepperBrokerDeclaration001))
        ->not
        ->toBeNull();

    expect($application->primaryApplicant()->commitments->first->hasTerm(TermSlug::PepperPrivacy001))
        ->not
        ->toBeNull();

    expect($application->secondaryPerson()->commitments->first->hasTerm(TermSlug::PepperPrivacy001))
        ->toBeNull();

    expect($application->primaryApplicant())
        ->lender_pepper_residency->toBe(ResidencyStatus::pr()->value)
        ->incomes->first()->lender_pepper_occupation->toBe(Occupation::BreweryWorker->value)
        ->incomes->first()->lender_pepper_industry->toBe(IndustryType::ArtsAndRecreationServices->value);

    expect($application->secondaryPerson())
        ->lender_pepper_residency->toBe(ResidencyStatus::citizen()->value);
});

it('handles empty fields', function () {
    $application = pepperConsumerApplication();

    $request = Request::create('', Request::METHOD_POST, [
        'lenderNotes' => null,
        'accountName' => null,
        'accountNumber' => null,
        'accountBsb' => null,
        'riskTier' => null,
        'submissionTarget' => null,
        'hasAcceptedTerms' => null,
        'whyDoesThisLoanTermSuitYourRequirements' => null,
        'whyDoesThisLoanTermSuitYourRequirementsOther' => null,
        'whatAreYouLookingForInYourLoan' => [],
        'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan' => null,
        'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange' => null,
        'areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm' => null,
        'doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan' => null,
        'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment' => null,
        'whyAreYouLookingAtRefinancing' => null,
        'whyAreYouLookingAtRefinancingOther' => null,
        'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan' => null,
        'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore' => null,
        'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther' => null,
        'people' => [
            [
                'id' => $application->primaryApplicant()->id,
                'residencyStatus' => null,
                'hasAcceptedTerms' => null,
                'incomes' => [
                    [
                        'id' => $application->primaryApplicant()->incomes->first()->id,
                        'occupation' => null,
                        'industry' => null,
                    ],
                ],
            ],
        ],
    ])->setUserResolver(fn () => $application->owner);

    app(PepperConsumer::class)->save($request, $application);

    expect($application->refresh())
        ->loan->submission_comments->toBeNull()
        ->loan->bank_account_name->toBeNull()
        ->loan->bank_account_number->toBeNull()
        ->loan->bank_bsb_number->toBeNull()
        ->loan->lender_pepper_risk_tier->toBeNull()
        ->loan->lender->pepper->submissionRequired->toBeNull();

    expect($application->primaryApplicant())
        ->lender_pepper_term_suit->toBeNull()
        ->lender_pepper_term_suit_details->toBeNull()
        ->lender_pepper_loan_looking_for->toBe([])
        ->lender_pepper_change_expected->toBeNull()
        ->lender_pepper_loan_repayment_after_change->toBeNull()
        ->lender_pepper_increase_loan_amount->toBeNull()
        ->lender_pepper_is_balloon_payment->toBeNull()
        ->lender_pepper_balloon_payment->toBeNull()
        ->lender_pepper_reduced_payment->toBeNull()
        ->lender_pepper_detailed_reason_for_refinance->toBeNull()
        ->lender_pepper_is_planning_to_retire->toBeNull()
        ->lender_pepper_response->toBeNull()
        ->lender_pepper_details->toBeNull();

    expect($application->commitments->first->hasTerm(TermSlug::PepperBrokerDeclaration001))
        ->toBeNull();

    expect($application->primaryApplicant()->commitments->first->hasTerm(TermSlug::PepperPrivacy001))
        ->toBeNull();

    expect($application->primaryApplicant())
        ->lender_pepper_residency->toBeNull()
        ->incomes->first()->lender_pepper_occupation->toBeNull()
        ->incomes->first()->lender_pepper_industry->toBeNull();
});

it('handles when an application does not have a primary applicant', function () {
    $application = pepperConsumerApplication();

    $application->primaryApplicant()->delete();

    $request = Request::create('', Request::METHOD_POST)
        ->setUserResolver(fn () => User::factory()->create());

    expect(fn () => app(PepperConsumer::class)->save($request, $application->refresh()))
        ->toThrow(InvalidArgumentException::class);
});

it('handles when an application does not have an owner', function () {
    $application = pepperConsumerApplication();

    $application->owner()->disassociate()->save();

    $request = Request::create('', Request::METHOD_POST)
        ->setUserResolver(fn () => User::factory()->create());

    expect(fn () => app(PepperConsumer::class)->save($request, $application->refresh()))
        ->toThrow(InvalidArgumentException::class);
});

it('handles when an application does not have a loan', function () {
    $application = pepperConsumerApplication();

    $application->loan()->delete();

    $request = Request::create('', Request::METHOD_POST)
        ->setUserResolver(fn () => User::factory()->create());

    expect(fn () => app(PepperConsumer::class)->save($request, $application->refresh()))
        ->toThrow(InvalidArgumentException::class);
});

it('validates lender-specific data', function (array $data, array $expected) {
    $application = pepperConsumerApplication();

    $application
        ->primaryApplicant()
        ->forceFill(['id' => '999'])
        ->save();

    $application
        ->incomes
        ->first()
        ->forceFill(['id' => '888'])
        ->save();

    expect(array_keys(Validator::make(
        data: $data,
        rules: app(PepperConsumer::class)->rules(),
    )->errors()->messages()))->toEqualCanonicalizing($expected);
})->with([
    'nothing' => [
        'data' => [],
        'expected' => [
            'lenderNotes',
            'accountName',
            'accountNumber',
            'accountBsb',
            'riskTier',
            'submissionTarget',
            'hasAcceptedTerms',
            'whyDoesThisLoanTermSuitYourRequirements',
            'whyDoesThisLoanTermSuitYourRequirementsOther',
            'whatAreYouLookingForInYourLoan',
            'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan',
            'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange',
            'areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm',
            'doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan',
            'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment',
            'whyAreYouLookingAtRefinancing',
            'whyAreYouLookingAtRefinancingOther',
            'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan',
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore',
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther',
            'people',
        ],
    ],
    'string lengths' => [
        'data' => [
            'lenderNotes' => null,
            'accountName' => null,
            'accountNumber' => null,
            'accountBsb' => null,
            'riskTier' => null,
            'submissionTarget' => null,
            'hasAcceptedTerms' => null,
            'whyDoesThisLoanTermSuitYourRequirements' => null,
            'whyDoesThisLoanTermSuitYourRequirementsOther' => str_repeat('a', 256),
            'whatAreYouLookingForInYourLoan' => [],
            'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan' => null,
            'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange' => str_repeat('a', 256),
            'areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm' => null,
            'doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan' => null,
            'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment' => null,
            'whyAreYouLookingAtRefinancing' => null,
            'whyAreYouLookingAtRefinancingOther' => str_repeat('a', 256),
            'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan' => null,
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore' => null,
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther' => str_repeat('a', 256),
            'people' => [],
        ],
        'expected' => [
            'whyDoesThisLoanTermSuitYourRequirementsOther',
            'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange',
            'whyAreYouLookingAtRefinancingOther',
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther',
        ],
    ],
    'strings' => [
        'data' => [
            'lenderNotes' => 1234,
            'accountName' => 1234,
            'accountNumber' => 1234,
            'accountBsb' => 1234,
            'riskTier' => null,
            'submissionTarget' => null,
            'hasAcceptedTerms' => null,
            'whyDoesThisLoanTermSuitYourRequirements' => null,
            'whyDoesThisLoanTermSuitYourRequirementsOther' => 1234,
            'whatAreYouLookingForInYourLoan' => [],
            'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan' => null,
            'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange' => 1234,
            'areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm' => null,
            'doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan' => null,
            'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment' => null,
            'whyAreYouLookingAtRefinancing' => null,
            'whyAreYouLookingAtRefinancingOther' => 1234,
            'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan' => null,
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore' => null,
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther' => 1234,
            'people' => [],
        ],
        'expected' => [
            'lenderNotes',
            'accountName',
            'accountNumber',
            'accountBsb',
            'whyDoesThisLoanTermSuitYourRequirementsOther',
            'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange',
            'whyAreYouLookingAtRefinancingOther',
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther',
        ],
    ],
    'enums' => [
        'data' => [
            'lenderNotes' => null,
            'accountName' => null,
            'accountNumber' => null,
            'accountBsb' => null,
            'riskTier' => null,
            'submissionTarget' => 'not an enum',
            'hasAcceptedTerms' => null,
            'whyDoesThisLoanTermSuitYourRequirements' => 'not an enum',
            'whyDoesThisLoanTermSuitYourRequirementsOther' => null,
            'whatAreYouLookingForInYourLoan' => ['not an enum'],
            'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan' => 'not an enum',
            'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange' => null,
            'areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm' => null,
            'doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan' => null,
            'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment' => 'not an enum',
            'whyAreYouLookingAtRefinancing' => 'not an enum',
            'whyAreYouLookingAtRefinancingOther' => null,
            'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan' => null,
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore' => 'not an enum',
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther' => null,
            'people' => [
                [
                    'id' => '999',
                    'residencyStatus' => 'not an enum',
                    'hasAcceptedTerms' => null,
                    'incomes' => [
                        [
                            'id' => '888',
                            'occupation' => 'not an enum',
                            'industry' => 'not an enum',
                        ],
                    ],
                ],
            ],
        ],
        'expected' => [
            'submissionTarget',
            'whyDoesThisLoanTermSuitYourRequirements',
            'whatAreYouLookingForInYourLoan.0',
            'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan',
            'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment',
            'whyAreYouLookingAtRefinancing',
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore',
            'people.0.residencyStatus',
            'people.0.incomes.0.occupation',
            'people.0.incomes.0.industry',
        ],
    ],
    'models' => [
        'data' => [
            'lenderNotes' => null,
            'accountName' => null,
            'accountNumber' => null,
            'accountBsb' => null,
            'riskTier' => null,
            'submissionTarget' => null,
            'hasAcceptedTerms' => null,
            'whyDoesThisLoanTermSuitYourRequirements' => null,
            'whyDoesThisLoanTermSuitYourRequirementsOther' => null,
            'whatAreYouLookingForInYourLoan' => [],
            'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan' => null,
            'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange' => null,
            'areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm' => null,
            'doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan' => null,
            'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment' => null,
            'whyAreYouLookingAtRefinancing' => null,
            'whyAreYouLookingAtRefinancingOther' => null,
            'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan' => null,
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore' => null,
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther' => null,
            'people' => [
                [
                    'id' => 'not an id',
                    'residencyStatus' => null,
                    'hasAcceptedTerms' => null,
                    'incomes' => [
                        [
                            'id' => 'not an id',
                            'occupation' => null,
                            'industry' => null,
                        ],
                    ],
                ],
            ],
        ],
        'expected' => [
            'people.0.id',
            'people.0.incomes.0.id',
        ],
    ],
]);
