<?php

namespace App\Lenders\Integrations\NowFinance;

use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Lookups\NowFinance\LoanPurpose;

class AccessSeeker
{
    use NowFinance;

    public string $endpoint = 'getCustomerAccessSeekerEligibility';

    private $application;

    private $loan;

    private $primaryApplicant;

    private $calculation;

    private $people;

    private $enums;

    private $commitments;

    public function __construct($application, $enums)
    {
        $this->application = $application;
        $this->calculation = $application->calculation;
        $this->loan = $application->loan;
        $this->primaryApplicant = $application->primaryApplicant();
        $this->people = $application->people()->has('parentParts')->get();
        $this->enums = $enums;
    }

    public function setPayload()
    {
        $liabilities = $this->primaryApplicant?->liabilities ?: collect();
        $isJointApplication = $this->isJointApplication($this->calculation->application_type);
        $applicants = $isJointApplication ? $this->people : collect([$this->primaryApplicant]);
        $numOfDebts = $applicants->map(fn ($person) => $this->getNumberOfDebts($this->loan->personal_loan_reason, $person->liabilities))->sum();
        $debtsDetails = ($numOfDebts > 0) ? $this->getDebtsDetails($liabilities) : [];
        $additionalLoanPurpose = $this->getAdditionalLoanPurpose($this->loan, $applicants, $numOfDebts);

        $applicantDetails = $this->getApplicantDetails($applicants, $this->enums);

        return array_merge($debtsDetails, $applicantDetails, [
            'loan_purpose' => LoanPurpose::fromNodifi($this->loan->personal_loan_reason),
            'loan_purpose_description' => $this->loan->lender->nowFinance->otherLoanPurposeDescription ?: $this->loan->personal_loan_reason,
            'loan_amount' => $this->loan->lender_loan_amount ?: 0,
            'term_in_months' => $this->loan->lender_submission_fields->termMonths,
            'billing_frequency' => $this->enums['billing_frequency'][$this->loan->lender_payment_frequency],
            'joint_application' => (int) $isJointApplication,

            'no_of_debts' => $numOfDebts,

            'additional_loan_purpose' => $additionalLoanPurpose,

            'secured_application' => '0',

            'origination_fee' => $this->loan->lender_submission_fields->brokerFee->toInteger(),
        ]);
    }

    private function isJointApplication(?ApplicationType $applicationType): bool
    {
        return ! in_array($applicationType, [
            ApplicationType::consumerIndividual(),
            ApplicationType::consumerIndividualNonBorrowingSpouse(),
        ]);
    }
}
