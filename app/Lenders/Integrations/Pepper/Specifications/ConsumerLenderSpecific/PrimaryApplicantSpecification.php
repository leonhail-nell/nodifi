<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific;

use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanTermSuitability;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RepaymentImpact;
use App\Models\Application\Person;
use App\Nodifi\Support\Specifications\ValidatorSpecification;

class PrimaryApplicantSpecification extends ValidatorSpecification
{
    public function __construct(private Person $person) {}

    public function rules(): array
    {
        return [
            'Why Does This Loan Term Suit Your Requirements Details' => [
                'nullable',
                'required_if:Why Does This Loan Term Suit Your Requirements,'.LoanTermSuitability::other()->value,
                'string',
                'max:1000',
            ],
            'What Type of Change is Expected' => [
                'nullable',
                'required_if:Any Forseeable Changes Impacting Loan Requirement,true',
            ],
            'What Type of Change is Expected Details' => [
                'nullable',
                'required_if:What Type of Change is Expected,'.RepaymentImpact::other()->value,
                'string',
                'max:1000',
            ],
            'How is the Applicant Planning to Pay the Loan if Retiring' => [
                'nullable',
                'required_if:Is the Applicant Planning to Retire,true',
            ],
            'How is the Applicant Planning to Pay the Loan if Retiring Details' => [
                'nullable',
                'required_if:How is the Applicant Planning to Pay the Loan if Retiring,'.LoanRepaymentMethod::other()->value,
                'string',
                'max:1000',
            ],
            'Residency Status' => [
                'required',
            ],
            'Privacy Declaration' => [
                'required',
                'accepted',
            ],
        ];
    }

    public function data(): array
    {
        $anyForeseeableChangesImpactingLoanRepayment = match (true) {
            $this->person->application?->requiresBid() => $this->person->application->bid?->has_changing_circumstances,
            $this->person->application?->requiresCpdd() => $this->person->application->creditProposalDisclosure?->has_changing_circumstances,
            default => null,
        };

        return [
            'Why Does This Loan Term Suit Your Requirements' => $this->person->lender_pepper_term_suit,
            'Why Does This Loan Term Suit Your Requirements Details' => $this->person->lender_pepper_term_suit_details,

            'Any Forseeable Changes Impacting Loan Requirement' => (bool) $anyForeseeableChangesImpactingLoanRepayment,
            'What Type of Change is Expected' => $this->person->lender_pepper_change_expected,
            'What Type of Change is Expected Details' => $this->person->lender_pepper_loan_repayment_after_change,

            'Is the Applicant Planning to Retire' => (bool) $this->person->lender_pepper_is_planning_to_retire,
            'How is the Applicant Planning to Pay the Loan if Retiring' => $this->person->lender_pepper_response,
            'How is the Applicant Planning to Pay the Loan if Retiring Details' => $this->person->lender_pepper_details,

            'Residency Status' => $this->person->lender_pepper_residency,
            'Privacy Declaration' => $this
                ->person
                ->commitments
                ->contains->hasTerm(TermSlug::PepperPrivacy001),
        ];
    }

    public function messages(): array
    {
        return [
            'Residency Status' => [
                'required' => "The :attribute for {$this->person->display_name} is required.",
            ],
            'Privacy Declaration' => [
                'accepted' => "The :attribute for {$this->person->display_name} must be accepted.",
            ],
            'How is the Applicant Planning to Pay the Loan if Retiring' => [
                'required_if' => 'How the applicant is planning to pay the loan after retiring is required.',
            ],
            'How is the Applicant Planning to Pay the Loan if Retiring Details' => [
                'required_if' => 'Details on how the applicant is planning to pay the loan after retiring is required.',
            ],
            'What Type of Change is Expected' => [
                'required_if' => 'The applicant\'s change in financial circumstances is required.',
            ],
            'What Type of Change is Expected Details' => [
                'required_if' => 'Details on the applicant\'s change in financial circumstances is required.',
            ],
        ];
    }
}
