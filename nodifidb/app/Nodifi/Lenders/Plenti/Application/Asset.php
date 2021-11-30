<?php

namespace App\Nodifi\Lenders\Plenti\Application;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\Plenti\BaseApi;
use App\Nodifi\Lenders\Traits\Plenti;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class Asset extends BaseApi
{

    use Plenti;

    const LENDER_NAME = 'api-asset-plenti';

    const LOAN_TYPE = 'asset';

    protected $updateURL = "FinanceQuote/application/";

    private $request, $endpoint, $param, $payload;

    protected function runLender()
    {
        $lenderSubs = $this->application->lenderSubs;
        $lenderSub = $lenderSubs->where('name', self::LENDER_NAME)->first();

        $this->payload = $this->preparePayload();

        if (is_null($lenderSub) ) {

            $this->setPostRequest();

            $response = $this->post($this->request, $this->endpoint . $this->param);

            if (is_array($response)) {

                abort("400", $response['message']);

            }

            $response = json_decode($response, TRUE);

            $lenderSub = new LenderSub;
            $lenderSub->application()->associate($this->application);
            $lenderSub->application;
            $lenderSub->external_reference = $response['Id'] ?? null;
            $lenderSub->name = self::LENDER_NAME;
            $lenderSub->save();


        }else{

            $this->referenceId = $lenderSub->external_reference;

            $this->setPatchRequest();

            $response = $this->put($this->request, $this->endpoint);

            if (is_array($response)) {

                abort("400", $response['message']);
            }

            $response = json_decode($response, TRUE);           

            if (is_array($response)) {

                abort("400", $response['message']);
            }

            $lenderSub->external_reference = $response['Id'] ?? null;
            $lenderSub->save();

        }

    }


    private function setPostRequest(){

        $this->request = $this->setRequest(self::LOAN_TYPE, $this->payload);

        $partnerId = config('services.' . $this->name . '.partner-asset-id');
        $this->endpoint = config('services.' . $this->name . '.full-app.url');
        $this->param = '?version=v2?partnerId=' . $partnerId;

    }

    private function setPatchRequest(){

        $appId = [
            "ApplicationId" => $this->referenceId
        ];

        $payloadwithAppId = array_merge($appId, $this->payload);

        $this->request = $this->setRequest(self::LOAN_TYPE, $payloadwithAppId);

        $this->endpoint = $this->updateURL . '/' .  $this->referenceId  . '/userquote';

    }


    protected function preparePayload()
    {

        // * Personal Data -------------------------------------
        $application = $this->application;
        $loan =   $application->loan;
        $people = $application->people;
        $person = $application->getPrimaryPerson();

        // * Spouse Income -------------------------------------

        $spouse = $this->getNonBorrowerSpouse($people);

        if (!is_null($spouse)) $spouseIncomes = $spouse->incomes;
       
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
        $broker =  $application->owner;

        // * AUX Fields -------------------------------------
        $auxPerson = $person->auxPeople->first();
        $auxLoan = $loan->auxLoan->first();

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
                    'residency' => $auxPerson->residency ?? null,
                ],
                'contact' => [
                    'mobileNumber' => $person->mobile_phone,
                    'email' => $person->email,
                ],
                'finances' => [
                    'employment' => $employmentArr['type'] ?? null,
                    'income' => (int) $this->sumMonthlyNetIncome($incomes) ?? 0, // * sum of current and secondary of primary person?
                    'numberOfDependants' => $this->calculateNumberOfDepedants($income->number_of_dependants) ?? 0,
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
                    'accountNumber' => $loan->bank_account_number ?? '00000000',
                ],
                'broker' => [
                    'brokerEmail' => $isLocal ? 'nodifi.user1@nodifi.com.au' : $broker->email,
                    // 'brokerMobile' => $this->getBrokerDetails($broker->email), //* this is not required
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
                    'customerReason' => $auxLoan->customer_reason ?? null,
                    'customerReasonExplanation' => $auxLoan->customer_reason_explanation ?? null,
                    'customerPaidMethodWhenLoanDue' => $auxLoan->customer_paid_method_when_loan_due ?? null,
                ]
            ]
        ];


    }

    private function sampleResponse(){

        return [
                "Id" => "1b50408d-de02-434c-8303-26945aab3e18",
                "Errors" => [],
                "IsCompleted" => false,
                "Type" => 0,
                "_links" =>  [
                    0 =>  [
                    "Rel" => "",
                    "Href" => "/application/1b50408d-de02-434c-8303-26945aab3e18"
                    ]
                ]
            ];
    }
}