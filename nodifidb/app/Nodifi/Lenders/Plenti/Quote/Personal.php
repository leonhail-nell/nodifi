<?php

namespace App\Nodifi\Lenders\Plenti\Quote;

use App\Http\Helpers\Tests\CommonHelpers;
use App\Nodifi\Lenders\Plenti\BaseApi;
use App\Nodifi\Lenders\Traits\Plenti;
use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    use Plenti;

    private $endpoint = 'FinanceQuote/application/quote';
    private $quoteResponse = [
        'name' => 'Plenti',
        'logo-class' => 'lender-logo-plenti',
        'supporting-docs' => [
            'Please check with lender.',
        ],
        'quotable' => 'No',
        'actual-payment' => [],
        'variables' => [],
    ];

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
        $this->request = [
            'headers' => ['Content-Type' => 'application/json',
                        'partnerId' => config('services.plenti.partner-personal-id')],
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
        $originationFee = $this->getOriginationFee($loan->lead_loan_amount,$loan->requested_broker_fee);
        
        $this->payload = [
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

    private function setQuoteResponse($response)
    {
        $response = json_decode($response, true);

        if (empty($response)) {
            return;
        }

        $loanTerm = $this->application->loan->quoted_term_months;
        $productQuotes = $response['productQuotes'];

        foreach ($productQuotes as $productQuote) {
            if ($productQuote['term'] == $loanTerm) {
                $termInMonths = $productQuote['term'];
                $monthlyPayment = $productQuote['repayment'];
                $amountFinance = $productQuote['loanAmount'];

                $comparison_rate = $this->getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, 0);
                
                list($bankFees,$monthlyAccountFee,$commissionIncGst, $riskFee, $originationFee) = $this->getUpfrontRepaymentFees($productQuote, $amountFinance);

                $this->quoteResponse['quotable'] = 'Yes';

                $this->quoteResponse['actual-payment'] = [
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
                    'comparison-rate' => $comparison_rate,
                ];
                
                $this->quoteResponse['variables'] = [
                    'ppsr' => 0,
                    'monthly-account-fee' => $monthlyAccountFee,
                    'setup-risk-fee' => $riskFee,
                ];
            }
        }
    }
}
