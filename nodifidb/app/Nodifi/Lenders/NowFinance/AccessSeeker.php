<?php

namespace App\Nodifi\Lenders\NowFinance;

use App\Nodifi\Lenders\Traits\NowFinance;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\ApplicationType;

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
        $liabilities = $this->primaryApplicant->liabilities()->get();
        $numOfDebts = $this->getNumberOfDebts($this->loan->personal_loan_reason, $liabilities);
        $debtsDetails = ($numOfDebts > 0) ? $this->getDebtsDetails($liabilities) : [];
        $maritalStatus = data_get($this->primaryApplicant, 'marital_status');
        $appType = data_get($this->calculation, 'application_type');
        $isJointApplication = $this->isJointApplication($maritalStatus, $appType);
        
        if($isJointApplication){
            $applicants = $this->people;
        } else {
            $applicants = collect([$this->primaryApplicant]);
        }

        $applicantDetails = $this->getApplicantDetails($applicants, $this->enums);

        return array_merge($debtsDetails, $applicantDetails, [
            'loan_purpose' => $this->enums['loan_purpose'][$this->loan->personal_loan_reason],
            'loan_amount' => $this->loan->requested_required_loan_amount,
            'term_in_months' => $this->loan->requested_term_months,
            'billing_frequency' => $this->enums['billing_frequency'][$this->loan->requested_payment_frequency],
            'joint_application' => $isJointApplication,

            'no_of_debts'=> $numOfDebts,

            'secured_application' => '0',

            'origination_fee' => $this->loan->requested_broker_fee ?? 0,
        ]);
    }
    
    private function isJointApplication(string $maritalStatus, string $appType)
    {
        return in_array(
            $maritalStatus, 
            [
                MaritalStatus::married()->value,
                MaritalStatus::deFacto()->value,
            ],
        ) && $appType != ApplicationType::consumerIndividual()->value ? 1 : 0;
    }
}
