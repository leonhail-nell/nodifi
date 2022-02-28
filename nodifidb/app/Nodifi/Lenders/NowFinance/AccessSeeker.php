<?php

namespace App\Nodifi\Lenders\NowFinance;

use App\Http\Helpers\LenderHelpers;
use App\Nodifi\Lenders\Traits\NowFinance;

class AccessSeeker
{
    use NowFinance;
    const NOW_FINANCE_INDIVIDUAL_SLUG = 'now-pl-submission-individual';
    const NOW_FINANCE_JOINT_SLUG = 'now-pl-submission-joint';

    public $endpoint = 'getCustomerAccessSeekerEligibility';

    private $application, $loan, $primaryApplicant,$isJointApplication,$calculation,$applicants,$enums;

    public function __construct($application,$enums){
        $this->application = $application;
        $this->calculation = $application->calculation;
        $this->loan = $application->loan;
        $this->primaryApplicant = $application->primaryApplicant();
        $this->applicants = $application->people()->has('parentParts')->get();
        $this->enums = $enums;
    }
    
    public function setPayload()
    {
        $liabilities = $this->primaryApplicant->liabilities()->get();

        $orginationFeeCriteria = $this->getOriginationFeeCriteria($this->loan->lead_loan_amount);
        $originationFee = min($this->loan->requested_broker_fee, $orginationFeeCriteria);

        $numOfDebts = $this->getNumberOfDebts($this->loan->personal_loan_reason, $liabilities);
        $debtsDetails = ($numOfDebts > 0) ? $this->getDebtsDetails($liabilities) : [];
        $this->isJointApplication = ($this->calculation->application_type == 'Consumer - Joint') ? 1 : 0;
        
        $termGroup = ($this->isJointApplication) ? self::NOW_FINANCE_JOINT_SLUG : self::NOW_FINANCE_INDIVIDUAL_SLUG;
        $params = [$this->application, $termGroup, $this->isJointApplication];
        $accessSeekerAuthorisation = $this->getTermCommitments($params,true);

        $applicantDetails = $this->getApplicantDetails($this->applicants, $this->enums);

        return array_merge($debtsDetails, $applicantDetails, $accessSeekerAuthorisation,[
            'loan_purpose' => $this->enums['loan_purpose'][$this->loan->personal_loan_reason],
            'loan_amount' => $this->loan->lead_loan_amount,
            'term_in_months' => $this->loan->quoted_term_months,
            'billing_frequency' => $this->enums['billing_frequency'][$this->loan->requested_payment_frequency],
            'joint_application' => $this->isJointApplication,

            'no_of_debts'=> $numOfDebts,

            'secured_application' => '0',

            'origination_fee' => $originationFee,
        ]);
    }

}
