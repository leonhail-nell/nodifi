<?php

namespace App\Nodifi\Lenders\NowFinance;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Traits\NowFinance;
use App\Nodifi\Lenders\NowFinance\AccessSeeker;

class SubmitApplication extends BaseApi
{
    use NowFinance;

    const NOW_FINANCE_INDIVIDUAL_SLUG = 'now-pl-submission-individual';
    const NOW_FINANCE_JOINT_SLUG = 'now-pl-submission-joint';

    private $endpoint = 'customerApplicationSubmission';
    private $income, $loan, $primaryApplicant, $occupancies, $liabilities, $expenses, $isJointApplication, $customerId, $hash;

    protected function runLender()
    {
        $application = $this->data();
        $this->calculation = $application->calculation;
        $this->loan = $application->loan;
        $this->primaryApplicant = $application->primaryApplicant();
        $this->applicants = $application->people()->has('parentParts')->get();
        $this->liabilities = $application->liabilities()->get();
        $this->expenses = $application->expenses()->get();
        
        //run access Seeker
        $accessSeeker = new AccessSeeker($application,$this->enums);
        $this->payload = $accessSeeker->setPayload();
        $this->setRequest();
        
        $response = $this->post($this->request, $accessSeeker->endpoint);
        
        if (is_array($response)) {
            abort('400', $response['message']);
        }

        $accessSeeker = json_decode($response, true);
        $this->customerId = $accessSeeker['data']['customerId'];
        $this->hash = $accessSeeker['data']['hash'];

        //run Submit app
        $this->setPayload();
        $this->setRequest();

        $response = $this->post($this->request, $this->endpoint);

        if (is_array($response)) {
            abort('400', $response['message']);
        } else {
            $response = json_decode($response, true);
            if (isset($response['message'])) {
                abort('400', $response['message']);
            } else {
                $this->saveReferenceId($response['data']['pcr_id'] ?? null);
            }
        }

    }

    protected function setPayload()
    {
        $accommodationPayedByPartner = 0;
        $livingExpensesPayedByPartner = 0;

        $applicantEmployerDetails = $this->getApplicantEmployerDetails($this->applicants, $this->enums);

        $livingExpensesDetails = $this->getLivingExpensesDetails($this->expenses, $this->enums);
        $accomodationExpensesDetails = $this->getAccommodationExpensesDetails($this->liabilities, $this->enums);
        
        $this->isJointApplication = ($this->calculation->application_type == 'Consumer - Joint') ? 1 : 0;
        $termGroup = ($this->isJointApplication) ? self::NOW_FINANCE_JOINT_SLUG : self::NOW_FINANCE_INDIVIDUAL_SLUG;
        $application = $this->data();
        $params = [$application, $termGroup, $this->isJointApplication];

        $termCommitments = $this->getTermCommitments($params);
        
        $primaryApplicantExp = $this->primaryApplicant->expenses()->first();
        $primaryApplicantInc = $this->primaryApplicant->incomes()->first();

        $accommodationPayedByPartner = (! empty($primaryApplicantExp->lender_now_finance_accommodations_payed_by_partner)) ? $primaryApplicantExp->lender_now_finance_accommodations_payed_by_partner : 0;

        $livingExpensesPayedByPartner = (! empty($primaryApplicantExp->lender_now_finance_living_expenses_payed_by_partner)) ? $primaryApplicantExp->lender_now_finance_living_expenses_payed_by_partner : 0;

        $this->payload = array_merge($applicantEmployerDetails, $livingExpensesDetails, $accomodationExpensesDetails, $termCommitments, [
            'customer_id'=> "".$this->customerId,
            'hash'=> "".$this->hash,

            'partner_employed'=> $primaryApplicantInc->lender_now_finance_partner_employed,
            'accommodations_payed_by_partner'=> $accommodationPayedByPartner,
            'living_expenses_payed_by_partner'=> $livingExpensesPayedByPartner,
        ]);
    }
    
    protected function setRequest()
    {
        $tokenKey = config('services.'.strtolower(str_replace(" ", "-", $this->lenderName)).'.token-key');
        
        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$tokenKey,
            ],
            'body' => json_encode($this->payload),
        ];
    }
}
