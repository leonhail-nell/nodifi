<?php

namespace App\Nodifi\Lenders\SocietyOne;

use App\Http\Helpers\CommonHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Traits\SocietyOne;
use Illuminate\Support\Facades\Log;

class RunQuote extends BaseApi
{
    use SocietyOne;

    private $endpoint = 'get-rate-estimate';

    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\lenders\SocietyOne';
    const CONFIG_PATH_LINUX = 'resources/files/lookup/lenders/SocietyOne';

    protected function runLender()
    {
        $application = $this->data();

        $this->setPayload();
        $this->setRequest();

        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\validation.php' : self::CONFIG_PATH_LINUX.'/validation.php';
        $validate = $this->validate($this->payload, $path);

        if (! $validate->fails()) {
            $results = $this->post($this->request, $this->endpoint);

            if (! isset($results['code'])) {
                $this->formatResponse($results, $application);

                if (empty($this->quoteResponse['actual-payment'])) {
                    Log::debug('Application ID: '.$application->id.' | SocietyOne is not quotable. | Payload : '.json_encode($this->payload));

                    return false;
                }
            } else {
                $this->quoteResponse['status'] = $results;
            }
        } else {
            Log::debug('Application ID: '.$application->id.' | SocietyOne unable to run: '.$validate->errors()->first().' | Payload : '.json_encode($this->payload));

            return false;
        }

        return $this->quoteResponse;
    }

    protected function setRequest()
    {
        /** @var \App\Nodifi\Lenders\Credentials\SocietyOne\Personal $credentials */
        $credentials = Credentials::forApplication($this->application);

        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'x-aggregator-id' => $credentials->aggregatorId,
                'x-broker-id' => $credentials->brokerId,
                'x-api-key' => $credentials->apiKey,
            ],
            'body' => json_encode($this->payload),
        ];
    }

    protected function setPayload()
    {
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();
        $occupancy = $this->getCurrentOccupancy($person->occupancies()->get());
        $income = $this->getCurrentIncome($person->incomes()->get());

        $termInMonthsResidential = $this->getTermMonthsCurrentResidential($person->occupancies()->get());
        $termInYearsResidential = $this->getTermYearsCurrentResidential($person->occupancies()->get());
        $termInMonthsEmployment = $this->getTimeInEmploymentMonths($person->incomes()->get());
        $termInYearsEmployment = $this->getTimeInEmploymentYears($person->incomes()->get());
        $maritalStatus = ($person->marital_status === 'DeFacto') ? 'Defacto' : $person->marital_status;
        $brokerServiceFee = $this->getOriginationFee($loan->requested_broker_fee);

        $this->payload = [
            'loan' => [
                'amount' => $loan->requested_required_loan_amount,
                'purpose' => $this->enums['purpose'][$loan->personal_loan_reason],
                'term' => $this->enums['term'][$loan->requested_term_months] ?? null,
                'repaymentFrequency' => 'Monthly',
                'brokerServiceFee' => $brokerServiceFee,
            ],

            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score,
                'relationshipStatus' => $maritalStatus,
            ],

            'residential' => [
                'residenceType' => $this->enums['residence_type'][$occupancy->residential_situation],
                'timeAtAddressMonths' => round($termInMonthsResidential),
                'timeAtAddressYears' => round($termInYearsResidential),
            ],

            'employment' => [
                'occupation' => 'Manager',
                'currentEmploymentTimeYears' => round($termInYearsEmployment),
                'currentEmploymentTimeMonths' => round($termInMonthsEmployment),
            ],
        ];
    }

    private function formatResponse($response, $application)
    {
        $response = json_decode($response, true);

        $rateEstimates = $this->getUnsecuredFromResponse($response['rateEstimates']);

        if (empty($rateEstimates)) {
            return;
        }

        $termInMonths = ($response['rateRequest']['term'] * 12);
        $monthlyPayment = $rateEstimates['repaymentAmount'];
        $amountFinance = $rateEstimates['totalLoanAmount'];

        $comparisonRate = $this->getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, 0);

        $this->quoteResponse = array_merge($this->quoteResponse, [
            'quotable' => 'Yes',
            'actual-payment' => [
                'base-rate' => 0,
                'customer-rate' => $rateEstimates['interestRate'],
                'term-in-months' => ($response['rateRequest']['term'] * 12),
                'monthly-payment' => $rateEstimates['repaymentAmount'],
                'commission-inc-gst' => 0,
                'bank-fees' => $rateEstimates['establishmentFee'],
                'broker-fee' => $response['rateRequest']['brokerServiceFee'],
                'naf' => $rateEstimates['totalLoanAmount'],
                'balloon' => 0,
                'account-fee' => 0,
                'comparison-rate' => $comparisonRate,
            ],
        ]);
    }

    private function getUnsecuredFromResponse($rateEstimates)
    {
        foreach ($rateEstimates as $rateEstimate) {
            if ($rateEstimate['loanType'] == 'Unsecured') {
                return $rateEstimate;
            }
        }
    }
}
