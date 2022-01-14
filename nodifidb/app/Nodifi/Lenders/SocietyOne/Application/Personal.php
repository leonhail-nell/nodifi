<?php

namespace App\Nodifi\Lenders\SocietyOne\Application;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\SocietyOne\BaseApi;
use App\Nodifi\Lenders\Traits\SocietyOne;
use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    //* Reference: https://uat-partner-api.societyone.com.au/api-docs/index.html#/Broker/submitApplication

    use SocietyOne;

    const LENDER_NAME = 'api-personal-society-one';

    const LOAN_TYPE = 'personal';

    // const LENDER_PREFIX = 'aux_plenti_';

    // const PLENTI_SLUG = 'plenti-submission-terms-1';

    private $request;
    private $endpoint = 'submit-application';
    private $param;
    private $payload;

    protected function runLender()
    {

        $lenderSubs = $this->application->lenderSubs;
        $lenderSub = $lenderSubs->where('name', self::LENDER_NAME)->first();

        $this->payload = $this->preparePayload();

        // dd($this->payload);

        // if (is_null($lenderSub) ) {

        $this->setRequest($this->payload);

        $response = $this->post($this->request, $this->endpoint);

        if (is_array($response)) {
            abort('400', $response['message']);
        }

        $response = json_decode($response, true);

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

    protected function preparePayload()
    {

        // * Personal Data -------------------------------------
        $application = $this->application;

        $loan = $application->loan;
        $people = $application->people;
        $person = $application->getPrimaryPerson();

        // * Terms and Conditions -------------------------------------

        // $terms = LenderHelpers::getTermsPerLender(self::PLENTI_SLUG);
        // $commitments = $application->commitments;
        // $commitedTerms = LenderHelpers::getCommitedTermPerLender($commitments, $terms);

        // * Spouse Income -------------------------------------

        $spouse = $this->getNonBorrowerSpouse($people);

        if (! is_null($spouse)) {
            $spouseIncomes = $spouse->incomes;
        }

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

        [$totalExpenses, $otherExpenses, $expense] = $this->sumLivingExpenses($expenses);

        $employmentStartDate = (! empty($income->start_date)) ? date('Y-m-d\TH:i:s', strtotime($income->start_date)) : null;

        $secondaryIncomes = $incomes->where('income_situation', 'Secondary');

      

        // $ownershipStatus = $this->mapOwnershipStatusFullapp($assets, $address['Current Occupancy']);

        // * AUX Fields -------------------------------------

        // * Array Map -------------------------------------
        // $debtsArr = $this->mapDebts($liabilities, $this->enums);

        $secIncomesArr = $this->getSecondaryIncomes($secondaryIncomes, $this->enums);

        dd($secIncomesArr);

        $isLocal = config('app.env') != 'production' ? true : false;
        $broker = $application->owner;

       

        return [

            'quote' => [
                'applicationId' => $application->guid,
                'amount' => $loan->lead_loan_amount,
                'term' => $loan->quoted_term_months, //* need enum
                'repaymentFrequency' => 'Monthly',
                'loanType' => $loan->loan_type, //* need enum
                'brokerServiceFee' => $loan->requested_broker_fee,
            ],
            'primaryIncome' => [
                'type' => $income->employment_job_status, //* need enum
                'name' => $income->employer_name ?? 'N/A',
                'amount' => (int) $this->sumMonthlyNetIncome($incomes) ?? 0,
                'frequency' => 'Monthly',
                'partnerIncome' => ($spouse != null) ? (int) $this->sumMonthlyNetIncome($spouseIncomes) : 0,
            ],
            'additionalIncome' => [
                'type' => null,
                'name' => null,
                'amount' => null,
                'frequency' => null,
            ],
            'debts' => [
                'type' => null,
                'financialInstitution' => null,
                'consolidate' => true,
                'limit' => null,
                'amountOwing' => null,
                'repaymentAmount' => null,
                'repaymentFrequency' => null,
                'jointMortgage' => null,
            ],
            'expenses' => [
                'rentAmount' => null,
                'rentFrequency' => null,
                'livingExpenses' => null,
            ],
            'assets' => [
                'ownership' => null,
                'assetType' => null,
                'make' => null,
                'model' => null,
                'registrationNumber' => null,
                'state' => 'NSW',
            ]
        
        ];
    }
}
