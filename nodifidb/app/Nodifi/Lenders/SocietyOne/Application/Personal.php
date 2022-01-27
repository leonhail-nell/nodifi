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

        $response = $this->post($this->payload, $this->endpoint);

        dd($response);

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
        $incomes = $person->incomes;
        $expenses = $person->expenses;
        // $assets = $person->assets;
        $liabilities = $person->liabilities;

        // * Calculate Variables -------------------------------------

        $income = $this->getCurrentIncome($incomes);

        $totalLivingExpenses = (int) $this->sumLivingExpenses($expenses) ?? 0;

        $secondaryIncomes = $incomes->where('income_situation', 'Secondary');

        // * AUX Fields -------------------------------------

        // * Array Map -------------------------------------

        $isLocal = config('app.env') != 'production' ? true : false;

        return [

            'quote' => [
                'applicationId' => $application->guid,
                'amount' => (int) $loan->lead_loan_amount,
                'term' => $this->mapTerms($loan->quoted_term_months),
                'repaymentFrequency' => 'Monthly',
                'loanType' => $this->enums['loan_type'][$loan->loan_type],
                'brokerServiceFee' => (int) $loan->requested_broker_fee,
            ],
            'primaryIncome' => [
                'type' => $this->enums['income_type'][$income->employment_job_status], //* need enum
                'name' => $income->employer_name ?? 'N/A',
                'amount' => (int) $this->sumMonthlyNetIncome($incomes) ?? 0,
                'frequency' => 'Monthly',
                'partnerIncome' => ($spouse != null) ? (int) $this->sumMonthlyNetIncome($spouseIncomes) : 0,
            ],
            'additionalIncome' => $this->getSecondaryIncomes($secondaryIncomes, $this->enums),
            'debts' => $this->mapDebts($liabilities, $this->enums),
            'expenses' => [
                'rentAmount' => (int) $this->sumRental($expenses) ?? 0,
                'rentFrequency' => 'Monthly',
                'livingExpenses' => (int) $totalLivingExpenses,
            ],
            // 'assets' => $this->mapAssets($assets, $this->enums)
        ];
    }
}
