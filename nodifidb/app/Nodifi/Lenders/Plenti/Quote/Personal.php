<?php

namespace App\Nodifi\Lenders\Plenti\Quote;

use App\Nodifi\Lenders\Plenti\BaseApi;
use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    protected function runLender()
    {
        $application = $this->data();

        $payload = $this->preparePayload();
        $validate = $this->getValidation($payload);

        $request = $this->setRequest('personal', $payload);
        $endpoint = config('services.'.$this->name.'.get-rate.url').'/quote';

        if (! $validate->fails()) {
            $results = $this->post($request, $endpoint);

            if (! isset($results['code'])) {
                $this->formatQuoteResponse($results);

                if (empty($this->quoteResponse['actual-payment'])) {
                    Log::debug('Application ID: '.$application->id.' | Plenti is not quotable. | Payload : '.json_encode($payload));

                    return false;
                }
            } else {
                $this->quoteResponse['status'] = $results;
            }
        } else {
            Log::debug('Application ID: '.$application->id.' | Plenti unable to run: '.$validate->errors()->first().' | Payload : '.json_encode($payload));

            return false;
        }

        return $this->quoteResponse;
    }

    private function preparePayload()
    {
        $application = $this->data();
        $loan = $application->loan;
        $person = $application->primaryApplicant();
        $occupancy = $this->getCurrentOccupancy($person->occupancies()->get());
        $income = $this->getCurrentIncome($person->incomes()->get());
        $termInMonthsEmployment = $this->getTimeInEmploymentMonths($person->incomes()->get());
        $termInYearsEmployment = $this->getTimeInEmploymentYears($person->incomes()->get());
        $originationFee = $this->getOriginationFee($loan->lead_loan_amount,$loan->requested_broker_fee);
        

        return [
            'experience' => 'Standard',
            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score,
            ],
            'loan' => [
                'amount' => $loan->lead_loan_amount,
                'purpose' => $this->enums['purpose'][$loan->personal_loan_reason],
                'securedLoan' => false,
            ],
            'employment' => [
                'employmentType' => $this->enums['employment_type'][$income->employment_job_status],
                'years' => round($termInYearsEmployment),
                'months' => round($termInMonthsEmployment),
                'isCurrent' => true,
            ],
            'housing'=> [
                'ownershipStatus'=> $this->enums['ownership_status'][$occupancy->residential_situation],
            ],
            'extraFields'=> [
                'brokerage' => $originationFee
            ],
            'platform'=> 'Retail',
        ];
    }
}
