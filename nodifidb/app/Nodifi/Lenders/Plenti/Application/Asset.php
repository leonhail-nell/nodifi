<?php

namespace App\Nodifi\Lenders\Plenti\Application;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Nodifi\Lenders\Plenti\BaseApi;
use App\Nodifi\Lenders\Traits\Plenti;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class Asset extends BaseApi
{

    use Plenti;

    protected function runLender()
    {

        // $this->application = $this->data();

        // dd($this->application);

        $payload = $this->preparePayload();

        $request = [
            'headers' => [
                'Content-Type' => $this->contentType,
            ],
            'body' => json_encode($payload),
        ];

        // dd(config('services.' . $this->name . '.full-app.url'));
        $partnerId = config('services.' . $this->name . '.partner-asset-id');
        $endpoint = config('services.' . $this->name . '.full-app.url');
        $param = '?version=v2?partnerId=' . $partnerId;
        $response = $this->postAPI($request, $endpoint . $param);

        $this->responseData   = $response['data'];
        $this->responseStatus = $response['status'];


    }

    protected function preparePayload()
    {

        // * Personal Data -------------------------------------

        $application = $this->application;

        dd($application);

        $loan =   $application->loan;
        $people = $application->people;
        $person = $application->getPrimaryPerson();

        // * Spouse Income -------------------------------------

        $spouse = $this->getNonBorrowerSpouse($people);
        $spouseIncomes = $spouse->incomes;

        // * Financial Objects -------------------------------------

        $occupancies = $person->occupancies;
        $purchase = $application->purchases->first();
        $incomes = $person->incomes;
        $expenses = $person->expenses;
        $assets = $person->assets;
        $liabilities = $person->liabilities;

        // * Calculate Variables -------------------------------------

        $address = $this->getCurrentAddressOccupancy($occupancies);
        $income = $this->getCurrentIncome($incomes);

        list($totalExpenses, $otherExpenses, $expense) = $this->sumLivingExpenses($expenses);

        $employmentStartDate =  (!empty($income->start_date)) ? date('Y-m-d\TH:i:s', strtotime($income->start_date)) : null;

        $secondaryIncomes = $incomes->where('income_situation', 'Secondary');

        // * Array Map -------------------------------------

        $secIncomesArr = $this->getSecondaryIncomes($secondaryIncomes, $this->enums);
        $employmentArr = $this->mapEmployment($income, $this->enums); // * Need to ask Chris if this is only when Kind is PAYG?
        $debtsArr = $this->mapDebts($liabilities, $this->enums);

        $isLocal = config('app.env') == 'local' ? true : false;
        $broker =  $application->creator;

        return [

            'Type' => 2,
            'DefinitionName' => 'wholesaleApplication',
            'Action' => 'RateEstimateCompleted',
            'Application' => [
                'applicant' => [
                    'firstName' => $person->first_name,
                    'middleName' => $person->middle_name,
                    'lastName' => $person->last_name,
                    'dateOfBirth' => [
                        'isoString' => date('Y-m-d\TH:i:s', strtotime($person->date_of_birth))
                    ],
                    'maritalStatus' => $this->enums['marital_status'][$person->marital_status],
                    'residency' => $this->getResidency($person),
                ],
                'contact' => [
                    'mobileNumber' => $person->mobile_phone,
                    'email' => $person->email,
                ],
                'finances' => [
                    'employment' => $employmentArr['type'] ?? null,
                    'income' => (int) $this->sumMonthlyNetIncome($incomes) ?? 0, // * sum of current and secondary of primary person?
                    'numberOfDependants' => $income->number_of_dependants ?? 0,
                ],
                'address' => [
                    'residentialAddress' => [
                        'streetNumber' => $address['Current Address']->street_number,
                        'street' => $address['Current Address']->street_name,
                        'suburb' => $address['Current Address']->suburb,
                        'postCode' => $address['Current Address']->postcode,
                        'state' => $this->enums['state'][$address['Current Address']->state] ?? $address['Current Address']->state,
                        'yearsAtAddress' => $this->getYearsResidency($address['Current Occupancy']->start_date, date('Y-m-d 00:00:00')),
                    ],
                    'previousAddress' => [
                        'streetNumber' => $address['Previous Address']->street_number,
                        'street' => $address['Previous Address']->street_name,
                        'suburb' => $address['Previous Address']->suburb,
                        'postCode' => $address['Previous Address']->postcode,
                        'state' => $this->enums['state'][$address['Previous Address']->state] ?? $address['Previous Address']->state,
                        'yearsAtAddress' => $this->getYearsResidency($address['Previous Occupancy']->start_date, $address['Current Occupancy']->start_date),
                    ],
                ],
                'expenses' => [
                    'netLivingExpenses' => $totalExpenses ?? 0,
                    'netLivingExpensesFrequency' => 'Monthly',
                    'forseeRepaymentAbilityChange' => false,
                    'foodAndGroceries' => [
                        'amount' => $expense->living_food_and_clothing ?? null,
                        'frequency' => 'Monthly'
                    ],
                    'utilities' => [
                        'amount' => $expense->living_utilities_and_rates ?? null,
                        'frequency' => 'Monthly'
                    ],
                    'phoneAndInternet' => [
                        'amount' => $expense->living_tv_and_communications ?? null,
                        'frequency' => 'Monthly'
                    ],
                    'transport' => [
                        'amount' => $expense->living_transport ?? null,
                        'frequency' => 'Monthly'
                    ],
                    'others' => [
                        'amount' => $otherExpenses ?? null,
                        'frequency' => 'Monthly'
                    ]
                ],
                'housing' => [
                    'ownershipStatus' => $this->mapOwnershipStatusFullapp($assets, $address['Current Occupancy']),
                    'propertyValue' => $this->mapPropertyValue($assets),
                    'monthlyMortgage' => $this->mapMonthlyMortgage($expenses),
                    'mortgageBalance' => $this->mapMortgageBalance($liabilities),
                ],
                'income' => [
                    'hasYTDDetail' => true,
                    'employmentStartDate' => $employmentStartDate,
                    'netIncome' => (int) $this->sumMonthlyNetIncome($incomes) ?? 0,
                    'netIncomeFrequency' => 'Monthly',
                    'spouseNetIncome' => ($spouse != null) ? (int) $this->sumMonthlyNetIncome($spouseIncomes) : 0,
                    'spouseNetIncomeFrequency' => 'Monthly',
                    'hasOtherIncome' => $secIncomesArr != null ? true : false,
                    'other' => $secIncomesArr,
                ],
                'employment' => [
                    $employmentArr // * Employment can be 1 or more
                ],
                'bank' => [
                    'accountNumber' => $loan->bank_account_number ?? null,
                ],
                'broker' => [
                    'brokerEmail' => $isLocal ? 'testbroker@test.com' : $broker->email,
                    'brokerMobile' => $isLocal ? '0413688492' : $this->getBrokerDetails($broker->email),
                    'brokerageAmount' => $loan->requested_broker_fee,
                    'rateDiscount' => (int) $loan->customer_discount_rate ?? 0,
                ],
                'debts' => $debtsArr, // * Debts can be 1 or more
                'loan' => [
                    'term' => "$loan->quoted_term_months",
                    'financeType' => $this->enums['finance_type'][$loan->sale_type],
                    'saleType' => $this->enums['sale_type'][$loan->sale_type],
                    'deposit' => (int) $purchase->cash_deposit,
                    'addon' => '0',
                    'purchasedPrice' => (int) $purchase->purchase_price,
                    'vehicleCondition' => $purchase->condition,
                    'modelYear' => $purchase->year_of_manufacture,
                ],
                'termsAndConditions' => [
                    'privacyAgreement' => true, // * collect from lender submission page
                    'creditReportingAgreement' => true, // * collect from lender submission page
                    'creditGuideConfirmation' => true, // * collect from lender submission page
                    'balloonPaymentConsentConfirmation' => true, // * collect from lender submission page
                ],
                'borrowerMetaInfo' => [
                    'sourceFromApi' => true,
                ],
                'balloonPayment' => [
                    'enableBalloonPayment' => !empty($loan->quoted_balloon) ? true : false,
                    'balloonPaymentAmount' => $loan->quoted_balloon ?? 0,
                    'balloonPaymentPercentage' => $loan->quoted_balloon > 0 ? ($loan->quoted_balloon / $purchase->required_loan_amount) * 100 : 0,
                    'customerReason' => 'Other', // * collect from lender submission page
                    'customerReasonExplanation' => 'This is PLS test', // * collect from lender submission page
                    'customerPaidMethodWhenLoanDue' => 'Cash', // * collect from lender submission page
                ]
            ]
        ];


    }

    protected function callApi($payload)
    {

        // * Prepare payload -------------------------------------------------------------------------------------------------------------------

        Log::info(
            "Flag. Class PlentiApplicationService. Application: {$this->application->id}",
            ['Payload ' => $payload]
        );

        // * API Call --------------------------------------------------------------------------------------------------------------------------

        if (!$payload) {

            Log::info("Error. Class Plenti Service. No Payload found for this Application: {$this->application->id}");
            return null;
        }

        $client = new Client();
        $url    = config('services.full-app.url') . config('services.full-app.url') . '?version=v2?partnerId=' . config('services.plenti.partner-asset-id');
        $request = [
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'body' => $payload,
        ];

        $response = $client->request('POST', $url, $request);
        $responseBody = $response->getBody()->getContents();

        // dd($response);
        Log::debug("Plenti->callApi . Application: {$this->application->id}", ['Response' => $responseBody]);

        return json_decode($responseBody, true);
    }


    private function formatResponse($response, $application)
    {

        $response = json_decode($response, true);

        if (empty($response)) {
            return null;
        }

        $applicationLoanTerm = $application->loan->quoted_term_months;
        $productQuotes = $response['productQuotes'];

        foreach ($productQuotes as $productQuote) {
            if ($productQuote['term'] == $applicationLoanTerm) {

                $termInMonths = $productQuote['term'];
                $monthlyPayment = $productQuote['repayment'];
                $amountFinance = $productQuote['loanAmount'];

                $comparison_rate = $this->getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, 0);

                $this->quoteResponse['quotable'] = "Yes";

                $this->quoteResponse['actual-payment'] = [
                    "base-rate" => $productQuote['financierRate'],
                    "customer-rate" => $productQuote['annualRate'],
                    "term-in-months" => $termInMonths,
                    "monthly-payment" => $monthlyPayment,
                    "commission-inc-gst" => 0,
                    "bank-fees" => 0,
                    "broker-fee" => 0,
                    "naf" => $amountFinance,
                    "balloon" => 0,
                    "account-fee" => 0,
                    "comparison-rate" => $comparison_rate
                ];
            }
        }
    }
}