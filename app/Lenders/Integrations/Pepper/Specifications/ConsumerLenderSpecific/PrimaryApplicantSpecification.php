<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific;

use App\Enablement\Support\LoanDetails;
use App\Enums\TermSlug;
use App\Exceptions\ApplicationException;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanTermSuitability;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\RepaymentImpact;
use App\Lenders\Integrations\Pepper\Support as Pepper;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;

class PrimaryApplicantSpecification extends ValidatorSpecification
{
    public function __construct(private Person $person) {}

    public function rules(): array
    {
        $details = LoanDetails::fromApplication($this->person->application ?: throw ApplicationException::noApplication($this->person));

        $isRefinance = (bool) SaleType::tryFromNull($this->person->application->loan?->sale_type)?->isRefinance();

        $pepperPerson = new Pepper\Person($this->person);

        return [
            'Why Does This Loan Term Suit Your Requirements' => [
                'required',
            ],
            'Why Does This Loan Term Suit Your Requirements Details' => [
                'nullable',
                'required_if:Why Does This Loan Term Suit Your Requirements,'.LoanTermSuitability::other()->value,
                'string',
                'max:1000',
            ],
            'What are you looking for in your loan?' => [
                'required',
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
            'Is the Applicant Planning to Retire' => [
                (new Pepper\Application($this->person->application)->requiresRetirementDisclaimer()) ? 'required' : 'nullable',
            ],
            'How is the Applicant Planning to Pay the Loan if Retiring' => [
                'nullable',
                'required_if:Is the Applicant Planning to Retire,1',
            ],
            'How is the Applicant Planning to Pay the Loan if Retiring Details' => [
                'nullable',
                'required_if:How is the Applicant Planning to Pay the Loan if Retiring,'.LoanRepaymentMethod::other()->value,
                'string',
                'max:1000',
            ],
            'Why are you looking at refinancing?' => [
                $isRefinance ? 'required' : 'nullable',
            ],
            'Why are you looking at refinancing details' => [
                $isRefinance ? 'required' : 'nullable',
            ],
            'Residency Status' => [
                $pepperPerson->requiresResidencyStatus() ? 'required' : 'nullable',
            ],
            'Privacy Declaration' => [
                'required',
                'accepted',
            ],
            'Balloon Payment Disclaimer' => [
                $details->balloon()->amount->isPositive() ? 'accepted' : null,
            ],
            'What do you intend to do at the end of the loan term with the balloon payment?' => [
                $details->balloon()->amount->isPositive() ? 'required' : 'nullable',
            ],
            'Insurances Cost Disclaimer' => [
                $this->person->application->policies->contains->is_financed ? 'accepted' : null,
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Why Does This Loan Term Suit Your Requirements' => $this->person->lender_pepper_term_suit,
            'Why Does This Loan Term Suit Your Requirements Details' => $this->person->lender_pepper_term_suit_details,

            'What are you looking for in your loan?' => $this->person->lender_pepper_loan_looking_for,

            'Any Forseeable Changes Impacting Loan Requirement' => filled($this->person->application)
                ? ((bool) new Pepper\Application($this->person->application)->anyForeseeableChangesImpactingLoanRepayment())
                : false,
            'What Type of Change is Expected' => $this->person->lender_pepper_change_expected,
            'What Type of Change is Expected Details' => $this->person->lender_pepper_loan_repayment_after_change,

            'Is the Applicant Planning to Retire' => $this->person->lender_pepper_is_planning_to_retire,
            'How is the Applicant Planning to Pay the Loan if Retiring' => $this->person->lender_pepper_response,
            'How is the Applicant Planning to Pay the Loan if Retiring Details' => $this->person->lender_pepper_details,

            'Why are you looking at refinancing?' => $this->person->lender_pepper_reduced_payment,
            'Why are you looking at refinancing details' => $this->person->lender_pepper_detailed_reason_for_refinance,

            'Residency Status' => $this->person->lender_pepper_residency,
            'Privacy Declaration' => $this
                ->person
                ->commitments
                ->contains->hasTerm(TermSlug::PepperPrivacy001),

            'Balloon Payment Disclaimer' => $this->person->lender_pepper_is_balloon_payment,
            'What do you intend to do at the end of the loan term with the balloon payment?' => $this->person->lender_pepper_balloon_payment,

            'Insurances Cost Disclaimer' => $this->person->lender_pepper_increase_loan_amount,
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

    public function transform(SpecificationMessage $message, string $field, string $errorName, string $errorMessage): SpecificationMessage
    {
        return $message->model($this->person);
    }
}
