<?php

namespace App\Nodifi\Lenders\NowFinance\Application;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\NowFinance\BaseApi;
use App\Nodifi\Lenders\Traits\NowFinance;

class Personal extends BaseApi
{
    use NowFinance;

    const LENDER_NAME = 'api-personal-now-finance';

    const NOW_FINANCE_INDIVIDUAL_SLUG = 'now-pl-submission-individual';
    const NOW_FINANCE_JOINT_SLUG = 'now-pl-submission-joint';

    const LOAN_TYPE = 'personal';

    const LENDER_PREFIX = 'lender_now_finance_';

    private $endpointAccessSeeker = 'getCustomerAccessSeekerEligibility';
    private $endpointSubmitApp = 'customerApplicationSubmission';

    private $application;

    private $income;

    private $loan;

    private $primaryApplicant;

    private $occupancies;

    private $liabilities;

    private $expenses;

    private $isJointApplication;

    protected function runLender()
    {
        $this->application = $this->data();
        $this->calculation = $this->application->calculation;
        $this->loan = $this->application->loan;
        $this->primaryApplicant = $this->application->primaryApplicant();
        $this->applicants = $this->application->people()->has('parentParts')->get();
        $this->liabilities = $this->application->liabilities()->get();
        $this->expenses = $this->application->expenses()->get();

        $lenderSubs = $this->application->lenderSubs;
        $lenderSub = $lenderSubs->where('name', self::LENDER_NAME)->first();

        // if (is_null($lenderSub)) {
        $response = $this->postSubmitApp();

        $lenderSub = new LenderSub;
        $lenderSub->application()->associate($this->application);
        $lenderSub->application;
        $lenderSub->external_reference = $response['data']['pcr_id'] ?? null;
        $lenderSub->name = self::LENDER_NAME;
        $lenderSub->save();
        // }
    }

    protected function postSubmitApp()
    {
        [$customerId, $hash] = $this->postAccessSeeker();

        $submitAppPayload = $this->prepareSubmitAppPayload($customerId, $hash);
        $this->setRequest($this->endpointSubmitApp, $submitAppPayload);

        $response = $this->post($submitAppPayload);

        if (is_array($response)) {
            abort('400', $response['message']);
        } else {
            $response = json_decode($response, true);
            if (isset($response['message'])) {
                abort('400', $response['message']);
            } else {
                return $response;
            }
        }
    }

    protected function postAccessSeeker()
    {
        $accessSeekerPayload = $this->prepareAccessSeekerPayload();
        $this->setRequest($this->endpointAccessSeeker, $accessSeekerPayload);

        $response = $this->post($accessSeekerPayload);

        if (is_array($response)) {
            abort('400', $response['message']);
        }

        $accessSeeker = json_decode($response, true);

        return [$accessSeeker['data']['customerId'], $accessSeeker['data']['hash']];
    }

    protected function prepareAccessSeekerPayload()
    {
        $liabilities = $this->primaryApplicant->liabilities()->get();

        $orginationFeeCriteria = $this->getOriginationFeeCriteria($this->loan->lead_loan_amount);
        $originationFee = min($this->loan->requested_broker_fee, $orginationFeeCriteria);

        $numOfDebts = $this->getNumberOfDebts($this->loan->personal_loan_reason, $liabilities);
        $debtsDetails = ($numOfDebts > 0) ? $this->getDebtsDetails($liabilities) : [];
        $this->isJointApplication = ($this->calculation->application_type == 'Consumer - Joint') ? 1 : 0;

        $applicantDetails = $this->getApplicantDetails($this->applicants, $this->enums);
        
        $termGroup = ($this->isJointApplication) ? self::NOW_FINANCE_JOINT_SLUG : self::NOW_FINANCE_INDIVIDUAL_SLUG;
        $params = [$this->application, $termGroup, $this->termSlugs, $this->isJointApplication];
        $accessSeekerAuthorisation = $this->getTermCommitments($params,true);

        return array_merge($debtsDetails, $applicantDetails, $accessSeekerAuthorisation, [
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

    protected function prepareSubmitAppPayload($customerId, $hash)
    {
        $accommodationPayedByPartner = 0;
        $livingExpensesPayedByPartner = 0;

        $applicantEmployerDetails = $this->getApplicantEmployerDetails($this->applicants, $this->enums);

        $livingExpensesDetails = $this->getLivingExpensesDetails($this->expenses, $this->enums);
        $accomodationExpensesDetails = $this->getAccommodationExpensesDetails($this->liabilities, $this->enums);

        $termGroup = ($this->isJointApplication) ? self::NOW_FINANCE_JOINT_SLUG : self::NOW_FINANCE_INDIVIDUAL_SLUG;

        $params = [$this->application, $termGroup, $this->termSlugs, $this->isJointApplication];

        $termCommitments = $this->getTermCommitments($params);
        
        $primaryApplicantExp = $this->primaryApplicant->expenses()->first();
        $primaryApplicantInc = $this->primaryApplicant->incomes()->first();

        $accommodationPayedByPartner = (! empty($primaryApplicantExp->lender_now_finance_accommodations_payed_by_partner)) ? $primaryApplicantExp->lender_now_finance_accommodations_payed_by_partner : 0;

        $livingExpensesPayedByPartner = (! empty($primaryApplicantExp->lender_now_finance_living_expenses_payed_by_partner)) ? $primaryApplicantExp->lender_now_finance_living_expenses_payed_by_partner : 0;

        return array_merge($applicantEmployerDetails, $livingExpensesDetails, $accomodationExpensesDetails, $termCommitments, [
            'customer_id'=> "$customerId",
            'hash'=> "$hash",

            'partner_employed'=> $primaryApplicantInc->lender_now_finance_partner_employed,
            'accommodations_payed_by_partner'=> $accommodationPayedByPartner,
            'living_expenses_payed_by_partner'=> $livingExpensesPayedByPartner,
        ]);
    }
}
