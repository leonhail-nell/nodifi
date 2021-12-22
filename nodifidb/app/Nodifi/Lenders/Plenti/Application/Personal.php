<?php

namespace App\Nodifi\Lenders\Plenti\Application;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\LenderHelpers;
use App\Models\Application\LenderSub;
use App\Models\Application\Term;
use App\Nodifi\Lenders\Plenti\BaseApi;
use App\Nodifi\Lenders\Traits\Plenti;
use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    //* Reference: https://api.ratesetter.com.au/integrationguide/personalLoan

    use Plenti;

    const LENDER_NAME = 'api-personal-plenti';

    const LOAN_TYPE = 'personal';

    const LENDER_PREFIX = 'aux_plenti_';

    const PLENTI_SLUG = 'plenti-submission-terms-1';

    private $request, $endpoint, $param, $payload;

    protected function runLender()
    {
        $lenderSubs = $this->application->lenderSubs;
        $lenderSub = $lenderSubs->where('name', self::LENDER_NAME)->first();

        $this->payload = $this->preparePayload();

        // if (is_null($lenderSub) ) {

            $this->setPostRequest();

            $response = $this->post($this->request, $this->endpoint);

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


        // }else{

        //     Log::error("Update Application is not supported of Plenti API.");

        // }

    }


    private function setPostRequest(){

        $this->request = $this->setRequest(self::LOAN_TYPE, $this->payload);
        $this->endpoint = config('services.' . $this->name . '.full-app.url');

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

        //* get all the terms belongs to plenti-submission-terms-1
        $commitments = $application->commitments;
        $committer = $commitments[1]->committer;
        $term = $commitments[0]->terms[0];

        $terms = Term::all();

        foreach ($terms as $key => $term) {

            $termGroup = $term->termGroups;

            foreach ($termGroup as $key => $tg) {
                
                // dd($tg->slug);
                if (isset($tg->slug) && ($tg->slug == self::PLENTI_SLUG)) {
                    $plentiTerms[] = $term;
                }

            }
        }

        // dd("here", $plentiTerms);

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

        // * AUX Fields -------------------------------------
        $auxPeople = $person->auxPeople;
        $auxLoans = $loan->auxLoans;
        $auxIncomes = $income->auxIncomes;

        $auxPerson = LenderHelpers::aux($auxPeople, self::LENDER_PREFIX . 'people');
        $auxLoan = LenderHelpers::aux($auxLoans, self::LENDER_PREFIX . 'loans');
        $auxIncome = LenderHelpers::aux($auxIncomes, self::LENDER_PREFIX . 'incomes');

        // * Array Map -------------------------------------

        $secIncomesArr = $this->getSecondaryIncomes($secondaryIncomes, $this->enums);
        $employmentArr = $this->mapEmployment($income, $this->enums, $auxIncome);
        $debtsArr = $this->mapDebts($liabilities, $this->enums);

        $isLocal = config('app.env') != 'production' ? true : false;
        $broker =  $application->owner;
        
        return [

            'Type' => 2,
            'DefinitionName' => 'personalLoanBrokerApplication',
            'Action' => 'RateEstimateCompleted',
            'Application' => [
                'applicant' => [
                    'firstName' => $person->first_name,
                    'middleName' => $isLocal ? 'CC RSONE' : $person->middle_name,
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
                'address' => $this->formatAddress($address),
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
                    'other' => $secIncomesArr ?? [],
                ],
                'employment' => [
                    $employmentArr // * Employment can be 1 or more
                ],
                'bank' => [
                    'accountNumber' => $loan->bank_account_number ?? '00000000',
                ],
                'broker' => [
                    'brokerEmail' => $isLocal ? 'carol.he+positivelending2@plenti.com.au' : $broker->email,
                    'brokerageAmount' => $this->getPersonalBrokerageAmount($loan) ?? 0,
                    'rateDiscount' => (int) $loan->customer_discount_rate ?? 0,
                ],
                'debts' => $debtsArr, // * Debts can be 1 or more
                'loan' => [
                    'amount' => $loan->lead_loan_amount ?? 0,
                    'purpose' => $this->enums['purpose'][$loan->personal_loan_reason] ?? null,
                    'purposeReason' => $this->enums['purpose'][$loan->personal_loan_reason] == 'Other' ? $loan->personal_loan_reason : null,
                    'term' => $this->getRequestedTerm($loan->quoted_term_months),
                ],
                'termsAndConditions' => [
                    'privacyAgreement' => true, // * collect from lender submission page
                    'creditReportingAgreement' => true, // * collect from lender submission page
                    'creditGuideConfirmation' => true, // * collect from lender submission page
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
                "Id" => "2306e8d8-792e-42fe-b24d-cb346415e42a",
                "Errors" => [],
                "IsCompleted" => false,
                "Type" => 0,
                "_links" =>  [
                    0 =>  [
                    "Rel" => "",
                    "Href" => "/application/2306e8d8-792e-42fe-b24d-cb346415e42a"
                    ]
                ]
            ];
    }
}