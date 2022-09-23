<?php

namespace App\Nodifi\Lenders\SocietyOne;

use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\LenderHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Traits\SocietyOne;
use Exception;
use Illuminate\Support\Facades\Log;

class SubmitApplication extends BaseApi implements SubmitsApplications
{
    use SocietyOne;

    private $request;
    public string $endpoint = 'submit-application';

    protected function runLender()
    {
        try {
            
            //* Call the SubmitQuoteApplication to get the applicationId
            $quote = new SubmitQuoteApplication($this->application, $this->lenderSlug);
            $quoteResponse = $quote->runLender();
            
            if(blank(data_get($quoteResponse, 'quoteRequest.applicationId'))){
                $this->failed(json_encode(data_get($quoteResponse, 'error')));
                    
                return;
            }

            $this->applicationId = data_get($quoteResponse, 'quoteRequest.applicationId');

            Log::info('Society One Application Id '.$this->applicationId);
           
            //* Run the SubmitApplication
            $this->setPayload();

            $this->setRequest();

            $response = $this->post($this->request, $this->endpoint);

            $response = json_decode($response, true);
            
            if(blank($this->applicationId)){
                $this->failed(json_encode(data_get($response, 'error')));
                    
                return;
            }

            $this->saveResponse($response, data_get($response, 'application.applicationId'));
            
        } catch (Exception $exception) {

            $this->failed(DataHelpers::makePrettyException($exception), $exception);

        }

        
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

        $incomes = $person->incomes;
        $expenses = $person->expenses;
        $liabilities = $person->liabilities;

        // * Calculate Variables -------------------------------------

        $income = $this->getCurrentIncome($incomes);

        $totalLivingExpenses = (int) $this->sumLivingExpenses($expenses) ?? 0;

        $secondaryIncomes = $incomes->where('income_situation', 'Secondary');
        $employmentJobStatus = $this->employmentJobStatusMapping($person, data_get($income, 'employment_job_status'));

        $this->payload = [

            'quote' => [
                'applicationId' => $this->applicationId,
                'amount' => (int) $loan->requested_required_loan_amount,
                'term' => $this->mapTerms(data_get($loan, 'quoted_term_months')),
                'repaymentFrequency' => $loan->requested_payment_frequency ?? 'Monthly',
                'loanType' => $this->enums['loan_type'][$loan->loan_type],
                'brokerServiceFee' => (int) $loan->requested_broker_fee,
            ],
            'primaryIncome' => [
                'type' => data_get($this->enums, "income_type.{$employmentJobStatus}"),
                'name' => $income->employer_name ?? 'N/A',
                'amount' => $this->netMonthlyAmountMapping($application) ?? 0,
                'frequency' => 'Monthly',
                'partnerIncome' => ($spouse != null) ? (int) $this->sumMonthlyNetIncome($spouseIncomes) : 0,
            ],
            'additionalIncome' => $this->getSecondaryIncomes($secondaryIncomes, $this->enums, $person),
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
