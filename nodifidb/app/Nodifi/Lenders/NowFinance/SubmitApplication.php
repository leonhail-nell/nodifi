<?php

namespace App\Nodifi\Lenders\NowFinance;

use App\Http\Helpers\DataHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Traits\NowFinance;
use Exception;
use Illuminate\Support\Arr;

class SubmitApplication extends BaseApi implements SubmitsApplications
{
    use NowFinance;

    public string $endpoint = 'customerApplicationSubmission';

    private $income;

    private $loan;

    private $primaryApplicant;

    private $occupancies;

    private $liabilities;

    private $expenses;

    private $customerId;

    private $hash;

    private $appType;

    private $termGroup = 'now-pl-submission-';

    private $termSlugs;

    private $committedTermSlugs;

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
            $this->appType = ($this->calculation->application_type == 'Consumer - Joint') ? 'joint' : 'individual';
            $this->termGroup = "{$this->termGroup}{$this->appType}";
            $this->termSlugs = data_get($this->enums, "terms.{$this->loanType}.{$this->appType}");

            //run access Seeker
            $accessSeeker = new AccessSeeker($application, $this->enums);
            $this->payload = array_merge(
                $accessSeeker->setPayload(),
                $this->commit(
                    $application,
                    $this->termGroup,
                    Arr::only($this->termSlugs, 'access_seeker_authorisation')
                )
            );

            $this->setRequest();

            $accessSeekerResponse = $this->post($this->request, $accessSeeker->endpoint);

            if (is_array($accessSeekerResponse)) {
                return;
            }

            $responseArr = json_decode($accessSeekerResponse, true);

            $this->customerId = data_get($responseArr, 'data.customerId');
            $this->hash = data_get($responseArr, 'data.hash');

            //run Submit app
            $this->setPayload();
            $this->setRequest();

            $response = $this->post($this->request, $this->endpoint);

            if (is_array($response)) {
                return;
            }

            $finalResponse = json_decode($response, true);

            if (blank(data_get($finalResponse, 'data.pcr_id'))) {
                $this->failed(json_encode($finalResponse));

                return;
            }

            $this->saveResponse(
                $finalResponse,
                data_get($finalResponse, 'data.pcr_id')
            );
        } catch (Exception $exception) {
            $this->failed(DataHelpers::makePrettyException($exception), $exception);
        }
    }

    protected function setPayload()
    {
        $application = $this->data();

        $accommodationPayedByPartner = 0;
        $livingExpensesPayedByPartner = 0;

        $applicantEmployerDetails = $this->getApplicantEmployerDetails($this->applicants, $this->enums);

        $livingExpensesDetails = $this->getLivingExpensesDetails($this->expenses, $this->enums);
        $accomodationExpensesDetails = $this->getAccommodationExpensesDetails($this->liabilities, $this->enums);

        $primaryApplicantExp = $this->primaryApplicant->expenses()->first();
        $primaryApplicantInc = $this->primaryApplicant->incomes()->first();

        $accommodationPayedByPartner = (! empty($primaryApplicantExp->lender_now_finance_accommodations_payed_by_partner)) ? $primaryApplicantExp->lender_now_finance_accommodations_payed_by_partner : 0;

        $livingExpensesPayedByPartner = (! empty($primaryApplicantExp->lender_now_finance_living_expenses_payed_by_partner)) ? $primaryApplicantExp->lender_now_finance_living_expenses_payed_by_partner : 0;

        $termsAndConditions = $this->commit(
            $application,
            $this->termGroup,
            Arr::except($this->termSlugs, 'access_seeker_authorisation')
        );

        $this->payload = array_merge($applicantEmployerDetails, $livingExpensesDetails, $accomodationExpensesDetails, [
            'customer_id' => (string) $this->customerId,
            'hash' => (string) $this->hash,
            'partner_employed' => (data_get($primaryApplicantInc, 'lender_now_finance_partner_employed') == 'Yes') ? 1 : 0,
            'accommodations_payed_by_partner' => $accommodationPayedByPartner,
            'living_expenses_payed_by_partner' => $livingExpensesPayedByPartner,
        ], $termsAndConditions);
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
