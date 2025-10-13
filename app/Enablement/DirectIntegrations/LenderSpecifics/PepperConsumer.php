<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\LenderSpecifics;

use App\Actions\Applications\CommitToTerm;
use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Data\Responses\LenderSpecificFormData;
use App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer\PepperConsumerData;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\BalloonRepaymentIntent;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRequirement;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanTermSuitability;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RefinancePurpose;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RepaymentImpact;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\Occupation;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Lenders\Integrations\Pepper\Enum\RiskTier;
use App\Lenders\Integrations\Pepper\Enum\SubmissionTarget;
use App\Lenders\Integrations\Pepper\Specifications\PepperConsumerLenderSpecificSpecification;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Support\Specifications\Contracts\Specification;
use App\Rules\AcceptedEnum;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class PepperConsumer implements LenderSpecifics
{
    public function __construct(
        private CommitToTerm $commitToTerm,
    ) {}

    public function supports(SupportedDirectIntegration $integration): bool
    {
        return $integration->lender === LenderSlug::Pepper
            && $integration->feature === LenderFeature::ConsumerSecured;
    }

    public function form(): LenderSpecificForm
    {
        return LenderSpecificForm::PepperConsumer;
    }

    public function data(Application $application): LenderSpecificFormData
    {
        return PepperConsumerData::fromApplication($application);
    }

    public function rules(): array
    {
        return [
            'lenderNotes' => [
                'present',
                'nullable',
                'string',
            ],
            'accountName' => [
                'present',
                'nullable',
                'string',
            ],
            'accountBsb' => [
                'present',
                'nullable',
                'string',
            ],
            'accountNumber' => [
                'present',
                'nullable',
                'string',
            ],
            'submissionTarget' => [
                'present',
                'nullable',
                Rule::enum(SubmissionTarget::class),
            ],
            'riskTier' => [
                'present',
                'nullable',
                new AcceptedEnum(RiskTier::class),
            ],
            'hasAcceptedTerms' => [
                'present',
                'nullable',
                'boolean',
            ],
            'whyDoesThisLoanTermSuitYourRequirements' => [
                'present',
                'nullable',
                new AcceptedEnum(LoanTermSuitability::class),
            ],
            'whyDoesThisLoanTermSuitYourRequirementsOther' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'whatAreYouLookingForInYourLoan' => [
                'present',
                'array',
            ],
            'whatAreYouLookingForInYourLoan.*' => [
                'required',
                new AcceptedEnum(LoanRequirement::class),
            ],
            'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan' => [
                'present',
                'nullable',
                new AcceptedEnum(RepaymentImpact::class),
            ],
            'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm' => [
                'present',
                'nullable',
                'boolean',
            ],
            'doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan' => [
                'present',
                'nullable',
                'boolean',
            ],
            'whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment' => [
                'present',
                'nullable',
                new AcceptedEnum(BalloonRepaymentIntent::class),
            ],
            'whyAreYouLookingAtRefinancing' => [
                'present',
                'nullable',
                new AcceptedEnum(RefinancePurpose::class),
            ],
            'whyAreYouLookingAtRefinancingOther' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan' => [
                'present',
                'nullable',
                'boolean',
            ],
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore' => [
                'present',
                'nullable',
                new AcceptedEnum(LoanRepaymentMethod::class),
            ],
            'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'people' => [
                'present',
                'array:id,residencyStatus,hasAcceptedTerms,incomes',
            ],
            'people.*.id' => [
                'required',
                'string',
                Rule::exists(Person::class, 'id'),
            ],
            'people.*.residencyStatus' => [
                'present',
                'nullable',
                new AcceptedEnum(ResidencyStatus::class),
            ],
            'people.*.hasAcceptedTerms' => [
                'present',
                'nullable',
                'boolean',
            ],
            'people.*.incomes' => [
                'present',
                'array:id,occupation,industry',
            ],
            'people.*.incomes.*.id' => [
                'required',
                'string',
                Rule::exists(Income::class, 'id'),
            ],
            'people.*.incomes.*.occupation' => [
                'present',
                'nullable',
                Rule::enum(Occupation::class),
            ],
            'people.*.incomes.*.industry' => [
                'present',
                'nullable',
                Rule::enum(IndustryType::class),
            ],
        ];
    }

    public function specification(Application $application): ?Specification
    {
        return new PepperConsumerLenderSpecificSpecification($application);
    }

    public function save(
        Request $request,
        Application $application,
    ): void {
        throw_if(
            is_null($application->loan),
            new InvalidArgumentException('Application has no loan.'),
        );

        throw_if(
            is_null($application->primaryApplicant()),
            new InvalidArgumentException('Application has no primary applicant.'),
        );

        throw_if(
            is_null($application->owner),
            new InvalidArgumentException('Application has no owner.'),
        );

        $lender = $application->loan->lender;

        $lender->pepper->submissionRequired = $request->enum('submissionTarget', SubmissionTarget::class)?->isSubmissionRequired();

        $application->loan->update([
            'submission_comments' => $request->input('lenderNotes'),
            'bank_account_name' => $request->input('accountName'),
            'bank_account_number' => $request->input('accountNumber'),
            'bank_bsb_number' => $request->input('accountBsb'),
            'lender' => $lender,
            'lender_pepper_risk_tier' => $request->input('riskTier'),
        ]);

        $application->primaryApplicant()->update([
            'lender_pepper_term_suit' => $request->input('whyDoesThisLoanTermSuitYourRequirements'),
            'lender_pepper_term_suit_details' => $request->input('whyDoesThisLoanTermSuitYourRequirementsOther'),
            'lender_pepper_loan_looking_for' => $request->input('whatAreYouLookingForInYourLoan'),
            'lender_pepper_change_expected' => $request->input('whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan'),
            'lender_pepper_loan_repayment_after_change' => $request->input('howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange'),
            'lender_pepper_increase_loan_amount' => $request->boolean('areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm'),
            'lender_pepper_is_balloon_payment' => $request->boolean('doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan'),
            'lender_pepper_balloon_payment' => $request->input('whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment'),
            'lender_pepper_reduced_payment' => $request->input('whyAreYouLookingAtRefinancing'),
            'lender_pepper_detailed_reason_for_refinance' => $request->input('whyAreYouLookingAtRefinancingOther'),
            'lender_pepper_is_planning_to_retire' => $request->boolean('isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan'),
            'lender_pepper_response' => $request->input('howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore'),
            'lender_pepper_details' => $request->input('howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther'),
        ]);

        $request->collect('people')->each(function ($personPayload) use ($application, $request) {
            $person = $application->people->first->hasKey($personPayload['id']);

            if (is_null($person)) {
                return;
            }

            $person->update([
                'lender_pepper_residency' => $personPayload['residencyStatus'],
            ]);

            $this->commitToTerm->__invoke(
                application: $application,
                committer: $request->authenticatedUser(),
                committed: $person,
                termSlug: TermSlug::PepperPrivacy001,
                isTermAccepted: (bool) $personPayload['hasAcceptedTerms'],
            );

            collect($personPayload['incomes'])->each(function ($incomePayload) use ($application) {
                $income = $application->incomes->first->hasKey($incomePayload['id']);

                if (is_null($income)) {
                    return;
                }

                $income->update([
                    'lender_pepper_occupation' => $incomePayload['occupation'],
                    'lender_pepper_industry' => $incomePayload['industry'],
                ]);
            });
        });

        if (filled($application->owner)) {
            $this->commitToTerm->__invoke(
                application: $application,
                committer: $request->authenticatedUser(),
                committed: $application->owner,
                termSlug: TermSlug::PepperBrokerDeclaration001,
                isTermAccepted: $request->boolean('hasAcceptedTerms'),
            );
        }
    }
}
