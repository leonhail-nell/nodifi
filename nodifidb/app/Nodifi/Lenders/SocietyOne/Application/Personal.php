<?php

namespace App\Nodifi\Lenders\SocietyOne\Application;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\SocietyOne\BaseApi;
use App\Nodifi\Lenders\SocietyOne\Quote\GetQuote;
use App\Nodifi\Lenders\Traits\SocietyOne;
use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    //* Reference: https://uat-partner-api.societyone.com.au/api-docs/index.html#/Broker/submitApplication

    use SocietyOne;

    const LENDER_NAME = 'api-personal-society-one';

    const LOAN_TYPE = 'personal';
    const TERM_GROUP_SLUG = 'society-pl-submission';

    private $request;
    private $endpoint = 'submit-application';
    private $quoteEndpoint = 'get-quote';
    private $param;
    private $payload;
    private $applicationId = null;

    protected function runLender()
    {
        //* run the Get Quote first
        $apiQuoteReq = $this->getQuote();


        $quoteResponse = $this->post($apiQuoteReq, $this->quoteEndpoint);

        $quoteResponse = json_decode($quoteResponse, true);

        // $quoteResponse = $this->sampleResponse();

        if (isset($quoteResponse['quoteRequest']['applicationId'])) {

            $this->applicationId = $quoteResponse['quoteRequest']['applicationId'];

            Log::info('Society One Application Id ' . $this->applicationId);
        }else{
            abort('400', 'Error in Get Quote. Unable to submit application.');
        }

        $this->payload = $this->preparePayload();

        $response = $this->post($this->payload, $this->endpoint);

        if (is_array($response)) {
            abort('400', $response['message']);
        }

        $response = json_decode($response, true);

        $lenderSub = new LenderSub;
        $lenderSub->application()->associate($this->application);
        $lenderSub->application;
        $lenderSub->external_reference = $response['application']['applicationId'] ?? null;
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

        $incomes = $person->incomes;
        $expenses = $person->expenses;
        $liabilities = $person->liabilities;

        // * Calculate Variables -------------------------------------

        $income = $this->getCurrentIncome($incomes);

        $totalLivingExpenses = (int) $this->sumLivingExpenses($expenses) ?? 0;

        $secondaryIncomes = $incomes->where('income_situation', 'Secondary');

        // * Array Map -------------------------------------

        $isLocal = config('app.env') != 'production' ? true : false;

        return [

            'quote' => [
                'applicationId' => $this->applicationId,
                'amount' => (int) $loan->lead_loan_amount,
                'term' => $this->mapTerms($loan->quoted_term_months),
                'repaymentFrequency' => $loan->requested_payment_frequency ?? 'Monthly',
                'loanType' => $this->enums['loan_type'][$loan->loan_type],
                'brokerServiceFee' => (int) $loan->requested_broker_fee,
            ],
            'primaryIncome' => [
                'type' => $this->enums['income_type'][$income->employment_job_status],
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

    private function getQuote()
    {
        $application = $this->application;
        $loan = $application->loan;
        $person = $application->getPrimaryPerson();

         // * Terms and Conditions -------------------------------------

        $terms = LenderHelpers::getTermsPerLender(self::TERM_GROUP_SLUG);
        $commitments = $application->commitments;
        $commitedTerms = LenderHelpers::getCommitedTermPerLender($commitments, $terms);

        // * Financial Objects -------------------------------------

        $occupancies = $person->occupancies;
        $incomes = $person->incomes;
        $income = $this->getCurrentIncome($incomes);
        $address = $this->getCurrentAddressOccupancy($occupancies);

        //* hardcoded some values to skip the credit check

        $arr = [

            'loan' => [
                'amount' => (int) $loan->lead_loan_amount,
                'purpose' => $this->enums['purpose'][$loan->personal_loan_reason] ?? null,
                'term' => $this->mapTerms($loan->quoted_term_months),
                'repaymentFrequency' => $loan->requested_payment_frequency ?? 'Monthly',
                'brokerServiceFee' => (int) $loan->requested_broker_fee, //* max is $990, FE should add validation to this before allowing the user to submit app
            ],
            'applicant' => [
                'firstName' => $this->isLocal ? 'Frank' : $person->first_name,
                'lastName' => $this->isLocal ? 'Thorn' : $person->last_name,
                'dateOfBirth' => $this->isLocal ? '11/10/1983' :  $person->date_of_birth->format('d/m/Y') ?? null,
                'driverLicenseNumber' => $this->isLocal ? '4444DL' : $person->drivers_licence_number,
                'email' => $person->email,
                'mobileNumber' => $person->mobile_phone,
                'visaStatus' => $this->getVisaStatus($person),
                'relationshipStatus' => $person->marital_status,
                'dependants' => "".$person->number_of_dependants."" ?? "0",
            ],
            'currentAddress' => [
                'unitNumber' => null,
                'streetNumber' => $this->isLocal ?  '18' : $address['Current Address']->street_number,
                'streetName' => $this->isLocal ?  'Henty' : $address['Current Address']->street_name,
                'streetType' => $this->isLocal ?  'Pl' : $address['Current Address']->street_type,
                'city' => $this->isLocal ?  'Bonnyrigg' : $address['Current Address']->suburb,
                'state' => $this->isLocal ?  'NSW' : $this->enums['state'][$address['Current Address']->state] ?? $address['Current Address']->state,
                'postCode' => $this->isLocal ?  '2177' : $address['Current Address']->postcode,
                'residenceType' => $this->enums['residence_type'][$address['Current Occupancy']->residential_situation],
                'timeAtAddressMonths' => (int) $this->getNumberOfStay($address['Current Occupancy']->start_date, $this->date, 'm') ?? 0,
                'timeAtAddressYears' => (int) $this->getNumberOfStay($address['Current Occupancy']->start_date, $this->date, 'y') ?? 0 ,
            ],
            'employment' => [
                'occupation' => $income->lender_society_one_occupation ?? null,
                'employmentType' => $this->enums['income_type'][$income->employment_job_status],
                'currentEmploymentTimeYears' => (int) $this->getNumberOfStay($income->start_date, $this->date, 'y') ?? 0,
                'currentEmploymentTimeMonths' => (int) $this->getNumberOfStay($income->start_date, $this->date, 'm') ?? 0,
            ],
            'termsAndConditions' => [
                'privacyDisclosureStatement' => LenderHelpers::getCommitment($commitedTerms, 'society-privacy-disclosure-001'),
                'electronicCommunicationConsent' => LenderHelpers::getCommitment($commitedTerms, 'society-privacy-disclosure-001'),
                'creditCheckConsent' => LenderHelpers::getCommitment($commitedTerms, 'society-credit-check-001'),
            ]
        ];

        if (isset($address['Previous Address'])) {

            $type = 'previousAddress';

            $arr[$type]['unitNumber'] = null;
            $arr[$type]['streetNumber'] = $address['Previous Address']->street_number;
            $arr[$type]['streetName'] = $address['Previous Address']->street_name;
            $arr[$type]['streetType'] = $address['Previous Address']->street_type;
            $arr[$type]['city'] = $address['Previous Address']->suburb;
            $arr[$type]['state'] = $this->enums['state'][$address['Previous Address']->state] ?? $address['Previous Address']->state;
            $arr[$type]['postCode'] = $address['Previous Address']->postcode;
            $arr[$type]['residenceType'] = $this->enums['residence_type'][$address['Previous Occupancy']->residential_situation];
            $arr[$type]['timeAtAddressMonths'] = (int) $this->getNumberOfStay($address['Previous Occupancy']->start_date, $this->date, 'm');
            $arr[$type]['timeAtAddressYears'] = (int) $this->getNumberOfStay($address['Previous Occupancy']->start_date, $address['Current Occupancy']->start_date, 'y');
        }

        return $arr;
        
    }

    private function sampleResponse()
    {
        return [
            "quoteRequest"=> [
                "applicationId"=> "db92f9de-c9f3-42c4-bd27-dc292a5eebe7",
                "createdAt"=> "2022-02-16T00=>18=>54.526Z",
                "amount"=> 45000,
                "term"=> 3,
                "repaymentFrequency"=> "Monthly",
                "brokerServiceFee"=> 1000
            ],
            "quotes"=> [
                [
                    "loanType"=> "Unsecured",
                    "repaymentAmount"=> 1542.81,
                    "interestRate"=> 11.49,
                    "totalLoanAmount"=> 46595,
                    "establishmentFee"=> 595
                ],
                [
                    "loanType"=> "Secured",
                    "repaymentAmount"=> 1520.18,
                    "interestRate"=> 10.49,
                    "totalLoanAmount"=> 46595,
                    "establishmentFee"=> 595,
                    "minSecurityValue"=> 5000
                ]
            ],
            "statusCode"=> 200
        ];

    }
}
