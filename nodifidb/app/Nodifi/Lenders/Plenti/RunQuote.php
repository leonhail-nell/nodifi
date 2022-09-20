<?php

namespace App\Nodifi\Lenders\Plenti;

use App\Http\Helpers\CommonHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Traits\Plenti;
use Illuminate\Support\Facades\Log;

class RunQuote extends BaseApi
{
    use Plenti;

    private $endpoint = 'FinanceQuote/application/quote';

    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\lenders\Plenti';
    const CONFIG_PATH_LINUX = 'resources/files/lookup/lenders/Plenti';

    protected function runLender()
    {
        $application = $this->data();

        $validationPath = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\validation.php' : self::CONFIG_PATH_LINUX.'/validation.php';

        $this->setPayload();
        $validate = $this->validate($this->payload, $validationPath);

        $this->setRequest();

        if (! $validate->fails()) {
            $results = $this->post($this->request, $this->endpoint);

            if (! isset($results['code'])) {
                $this->setQuoteResponse($results);

                if (empty($this->quoteResponse['actual-payment'])) {
                    Log::debug('Application ID: '.$application->id.' | Plenti is not quotable. | Payload : '.json_encode($this->payload));

                    return false;
                }
            } else {
                $this->quoteResponse['status'] = $results;
            }
        } else {
            Log::debug('Application ID: '.$application->id.' | Plenti unable to run: '.$validate->errors()->first().' | Payload : '.json_encode($this->payload));

            return false;
        }

        return $this->quoteResponse;
    }

    protected function setRequest()
    {
        /** @var \App\Nodifi\Lenders\Credentials\Plenti\Plenti $credentials */
        $credentials = Credentials::forApplication($this->application);

        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'partnerId' => $credentials->partnerId,
            ],
            'body' => json_encode($this->payload),
        ];
    }

    protected function setPayload()
    {
        $application = $this->data();
        $loan = $application->loan;
        $person = $application->primaryApplicant();
        $occupancy = $this->getCurrentOccupancy($person->occupancies()->get());
        $income = $this->getCurrentIncome($person->incomes()->get());
        $termInMonthsEmployment = $this->getTimeInEmploymentMonths($person->incomes()->get());
        $termInYearsEmployment = $this->getTimeInEmploymentYears($person->incomes()->get());
        $originationFee = $this->getOriginationFee($loan->requested_required_loan_amount, $loan->requested_broker_fee);

        $this->payload = [
            'experience' => 'Standard',
            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score,
            ],
            'loan' => [
                'amount' => $loan->requested_required_loan_amount,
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
                'brokerage' => $originationFee,
            ],
            'platform'=> 'Retail',
        ];
    }

    private function setQuoteResponse($response)
    {
        $response = json_decode($response, true);

        if (empty($response)) {
            return;
        }

        $loanTerm = $this->application->loan->requested_term_months;

        if ($productQuote = collect($response['productQuotes'] ?? [])->firstWhere('term', $loanTerm)) {
            $termInMonths = $productQuote['term'];
            $monthlyPayment = $productQuote['repayment'];
            $amountFinance = $productQuote['loanAmount'];

            $comparisonRate = $this->getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, 0);

            [$bankFees, $monthlyAccountFee, $commissionIncGst, $riskFee, $originationFee] = $this->getUpfrontRepaymentFees($productQuote, $amountFinance);

            $this->quoteResponse = array_merge($this->quoteResponse, [
                'quotable' => 'Yes',
                'actual-payment' => [
                    'base-rate' => $productQuote['financierRate'],
                    'customer-rate' => $productQuote['annualRate'],
                    'term-in-months' => $termInMonths,
                    'monthly-payment' => $monthlyPayment,
                    'commission-inc-gst' => $commissionIncGst,
                    'bank-fees' => $bankFees,
                    'broker-fee' => $originationFee,
                    'naf' => $amountFinance,
                    'balloon' => 0,
                    'account-fee' => $monthlyAccountFee,
                    'comparison-rate' => $comparisonRate,
                ],
                'variables' => [
                    'ppsr' => 0,
                    'monthly-account-fee' => $monthlyAccountFee,
                    'setup-risk-fee' => $riskFee,
                ],
            ]);
        }
    }
}
