<?php

namespace App\Nodifi\Lenders\NowFinance;

use App\Http\Helpers\DataHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Traits\NowFinance;
use Exception;

class SubmitApplication extends BaseApi implements SubmitsApplications
{
    use NowFinance;

    const NOW_FINANCE_INDIVIDUAL_SLUG = 'now-pl-submission-individual';
    const NOW_FINANCE_JOINT_SLUG = 'now-pl-submission-joint';

    public string $endpoint = 'customerApplicationSubmission';
    private $income;
    private $loan;
    private $primaryApplicant;
    private $occupancies;
    private $liabilities;
    private $expenses;
    private $isJointApplication;
    private $customerId;
    private $hash;
    private $commitments;
    private $appType;

    protected function runLender()
    {
        try {
            $application = $this->data();
            $this->calculation = $application->calculation;
            $this->loan = $application->loan;
            $this->primaryApplicant = $application->primaryApplicant();
            $this->applicants = $application->people()->has('parentParts')->get();
            $this->liabilities = $application->liabilities()->get();
            $this->expenses = $application->expenses()->get();
            $this->commitments = $application->commitments;
            $this->appType = ($this->calculation->application_type == 'Consumer - Joint') ? 'joint' : 'individual';

            //run access Seeker
            $accessSeeker = new AccessSeeker($application, $this->enums);
            $this->payload = $accessSeeker->setPayload();
            $this->payload['access_seeker_authorisation'] = $this->commit($this->commitments, $this->enums['access_seeker_authorisation'][$this->appType]);
            $this->setRequest();
            $response = $this->post($this->request, $accessSeeker->endpoint);

            $accessSeeker = json_decode($response, true);

            $this->customerId = $accessSeeker['data']['customerId'];
            $this->hash = $accessSeeker['data']['hash'];

            //run Submit app
            $this->setPayload();
            $this->setRequest();

            $response = $this->post($this->request, $accessSeeker->endpoint);

            $accessSeeker = json_decode($response, true);

            $this->customerId = $accessSeeker['data']['customerId'];
            $this->hash = $accessSeeker['data']['hash'];

            //run Submit app
            $this->setPayload();
            $this->setRequest();

            $response = $this->post($this->request, $this->endpoint);
            $response = json_decode($response, true);

            $this->saveResponse($response, data_get($response, 'data.pcr_id'));
        } catch (Exception $exception) {
            $this->failed(DataHelpers::makePrettyException($exception));
        }
    }

    protected function setPayload()
    {
        $accommodationPayedByPartner = 0;
        $livingExpensesPayedByPartner = 0;

        $applicantEmployerDetails = $this->getApplicantEmployerDetails($this->applicants, $this->enums);

        $livingExpensesDetails = $this->getLivingExpensesDetails($this->expenses, $this->enums);
        $accomodationExpensesDetails = $this->getAccommodationExpensesDetails($this->liabilities, $this->enums);

        $primaryApplicantExp = $this->primaryApplicant->expenses()->first();
        $primaryApplicantInc = $this->primaryApplicant->incomes()->first();

        $accommodationPayedByPartner = (! empty($primaryApplicantExp->lender_now_finance_accommodations_payed_by_partner)) ? $primaryApplicantExp->lender_now_finance_accommodations_payed_by_partner : 0;

        $livingExpensesPayedByPartner = (! empty($primaryApplicantExp->lender_now_finance_living_expenses_payed_by_partner)) ? $primaryApplicantExp->lender_now_finance_living_expenses_payed_by_partner : 0;

        $this->payload = array_merge($applicantEmployerDetails, $livingExpensesDetails, $accomodationExpensesDetails, [
            'customer_id'=> ''.$this->customerId,
            'hash'=> ''.$this->hash,

            'accuracy_acknowledgement'=> $this->commit($this->commitments, $this->enums['accuracy_acknowledgement'][$this->appType]),
            'privacy_consent_provided'=> $this->commit($this->commitments, $this->enums['privacy_consent_provided'][$this->appType]),
            'discretionary_expenses_acknowledgement'=> $this->commit($this->commitments, $this->enums['discretionary_expenses_acknowledgement'][$this->appType]),
            'electronic_communication_acknowledgement'=> $this->commit($this->commitments, $this->enums['electronic_communication_acknowledgement'][$this->appType]),
            // "equifax_ve_acknowledgement"=> $this->commit($this->commitments, $this->enums['equifax_ve_acknowledgement'][$this->appType]),
            'equifax_ve_acknowledgement'=> false,

            'partner_employed'=> $primaryApplicantInc->lender_now_finance_partner_employed,
            'accommodations_payed_by_partner'=> $accommodationPayedByPartner,
            'living_expenses_payed_by_partner'=> $livingExpensesPayedByPartner,
        ]);
    }

    protected function setRequest()
    {
        /** @var \App\Nodifi\Lenders\Credentials\NowFinance\Personal $credentials */
        $credentials = Credentials::forApplication($this->application);

        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => "Bearer {$credentials->tokenKey}",
            ],
            'body' => json_encode($this->payload),
        ];
    }
}
