<?php

namespace App\Traits;

use App\Enums\BidLenderType;
use App\Enums\YesNo;
use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\BidPDFHelpers as Helpers;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Salesforce\SalesforceException;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Exception;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use RuntimeException;

trait BidPDF
{
    public static function getApplicants($application)
    {
        $people = $application->people()->has('parentParts')->get();

        return $people->map(fn ($person) => [
            'firstname' => $person->first_name,
            'lastname' => $person->last_name,
            'address' => $person->occupancies->first->isCurrent()?->address->complete,
            'email' => $person->email,
            'type' => $person->isNonBorrower() ? 'non-borrower' : 'borrower',
        ])
            ->groupBy('type')
            ->toArray();
    }

    public static function getIncomes($application)
    {
        $primaryPerson = $application->primaryApplicant()->first_name;
        $resultData = [];
        $totalIncome = 0;
        $incomes = Helpers::getResourceHasPeopleParentParts($application, 'incomes', ['people', 'kind'])
            ->where('income_situation', '<>', 'Previous');

        foreach ($incomes as $income) {
            $applicantName = $income->people->first()->first_name;
            $data = self::getIncomeData($income);
            $amount = $data['amount'];

            if ($income->people->count() > 1) {
                $resultData[$primaryPerson][$income->id] = [
                    'Type' => $data['type'],
                    'Who' => $income->people->pluck('first_name')->implode(', '),
                    'Frequency' => 'Monthly',
                    'Amount' => '$ '.number_format($amount, 2),
                ];
            } else {
                if (isset($resultData[$primaryPerson][$income->id])) {
                    continue;
                }

                $resultData[$applicantName][$income->id] = [
                    'Type' => $data['type'],
                    'Who' => $applicantName,
                    'Frequency' => 'Monthly',
                    'Amount' => '$ '.number_format($amount, 2),
                ];
            }
            $totalIncome += $amount;
        }

        $resultData['Monthly Total'] = '$ '.number_format($totalIncome, 2);

        return $resultData;
    }

    public static function getExpenses($application)
    {
        $nonLivingExpenses = self::getNonLivingExpenses($application);
        $livingExpenses = self::getLivingExpenses($application);

        $returnData = array_merge($livingExpenses, $nonLivingExpenses);

        $returnData['Monthly Total'] = Money::make(
            collect($returnData)
                ->pluck('Amount')
                ->map(fn (string $amount) => Str::replace(['$', ','], '', $amount))
                ->sum()
        )->toDollars();

        return $returnData;
    }

    public static function getAssets($application)
    {
        $primaryPerson = $application->primaryApplicant()->first_name;
        $resultData = [];
        $totalAsset = 0;
        $assets = Helpers::getResourceHasPeopleParentParts($application, 'assets', ['people', 'kind']);

        foreach ($assets as $asset) {
            $applicantName = $asset->people->first()->first_name;

            if ($asset->people->count() > 1) {
                $resultData[$primaryPerson][$asset->id] = [
                    'Type' => Helpers::getKindNames($asset),
                    'Who' => $asset->people->pluck('first_name')->implode(', '),
                    'Value' => '$ '.number_format($asset->asset_value, 2),
                ];
            } else {
                if (isset($resultData[$primaryPerson][$asset->id])) {
                    continue;
                }

                $resultData[$applicantName][$asset->id] = [
                    'Type' => Helpers::getKindNames($asset),
                    'Who' => $applicantName,
                    'Value' => '$ '.number_format($asset->asset_value, 2),
                ];
            }
            $totalAsset += $asset->asset_value;
        }
        $resultData['Total'] = '$ '.number_format($totalAsset, 2);

        return $resultData;
    }

    public static function getLiabilities($application)
    {
        $primaryPerson = $application->primaryApplicant()->first_name;
        $resultData = [];
        $totalAmountOwing = 0;
        $totalCreditLimit = 0;
        $totalMonthlyPayment = 0;
        $liabilities = Helpers::getResourceHasPeopleParentParts($application, 'liabilities', ['people', 'kind', 'expenses']);

        foreach ($liabilities as $liability) {
            $applicantName = $liability->people->first()->first_name;
            $monthlyExpenses = self::getSumMonthlyTotalExpense($liability);

            if ($liability->people->count() > 1) {
                $resultData[$primaryPerson][$liability->id] = [
                    'Type' => Helpers::getKindNames($liability),
                    'Who' => $liability->people->pluck('first_name')->implode(', '),
                    'Financial Institution' => $liability->financial_institution,
                    'Amount Owing' => '$ '.number_format($liability->amount_owing, 2),
                    'Credit Limit' => '$ '.number_format($liability->credit_limit, 2),
                    'Monthly Payment' => '$ '.number_format($monthlyExpenses, 2),
                    'TBPO' => $liability->to_be_paid_out,
                ];
            } else {
                if (isset($resultData[$primaryPerson][$liability->id])) {
                    continue;
                }

                $resultData[$applicantName][$liability->id] = [
                    'Type' => Helpers::getKindNames($liability),
                    'Who' => $applicantName,
                    'Financial Institution' => $liability->financial_institution,
                    'Amount Owing' => '$ '.number_format($liability->amount_owing, 2),
                    'Credit Limit' => '$ '.number_format($liability->credit_limit, 2),
                    'Monthly Payment' => '$ '.number_format($monthlyExpenses, 2),
                    'TBPO' => $liability->to_be_paid_out,
                ];
            }

            if ($liability->to_be_paid_out != 'Yes') {
                $totalAmountOwing += $liability->amount_owing;
                $totalCreditLimit += $liability->credit_limit;
                $totalMonthlyPayment += $monthlyExpenses;
            }
        }

        $resultData['Total Amount Owing'] = '$ '.number_format($totalAmountOwing, 2);
        $resultData['Total Credit Limit'] = '$ '.number_format($totalCreditLimit, 2);
        $resultData['Monthly Total Expense'] = '$ '.number_format($totalMonthlyPayment, 2);

        return $resultData;
    }

    public static function getBorrowerSummary($application)
    {
        $borrower = [];
        $people = $application->people()->has('parentParts')->get();

        foreach ($people as $person) {
            if (! $person->isNonBorrower()) {
                $occupancies = $person->occupancies()
                    ->orderBy('start_date', 'desc')->get();
                $incomes = $person->incomes()->get();
                $name = $person->first_name.' '.$person->last_name;

                $borrower[$name]['is_nonBorrower'] = $person->isNonBorrower();
                $borrower[$name]['personal_details'] = [
                    'name' => $name,
                    'dob' => Helpers::getDateFormat($person->date_of_birth),
                    'gender' => $person->gender,
                    'marital_status' => $person->marital_status,
                ];

                $borrower[$name]['identification'] = [
                    'drivers_licence_number' => $person->drivers_licence_number,
                    // 'bank_account' => $this->case->bank_account_number,
                    'bank_account' => null,
                ];

                $borrower[$name]['contact'] = [
                    'home' => $person->other_phone,
                    'business' => '',
                    'mobile' => $person->mobile_phone,
                    'email' => $person->email,
                ];

                $borrower[$name]['citizenship'] = [
                    'citizenship' => $person->primary_country_of_citizenship,
                    'visa' => $person->visa,
                ];

                $borrower[$name]['dependants'] = [
                    'dependants' => $person->age_of_dependants,
                ];

                foreach ($occupancies as $occupancy) {
                    $residential_status = $occupancy->occupancy_situation;
                    $date = ($residential_status == 'Current') ? Helpers::getDateFormat($occupancy->start_date) : Helpers::getDateFormat($occupancy->start_date).' - '.Helpers::getDateFormat($occupancy->end_date);

                    $borrower[$name]['address_history'][] = ['address' => $occupancy->address->complete, 'date' => $date, 'status' => $residential_status];
                }

                // employment history
                $incomes = $person->incomes()->orderBy('start_date', 'desc')->get();

                $borrower[$name]['employment_history'] = Helpers::getDataArrayFormat('situation');

                foreach ($incomes as $income) {
                    // $address = $income->address()->first();

                    $from = null;

                    switch ($income->income_situation) {
                        case 'Current':
                        case 'Secondary':
                            $from = Helpers::getDateFormat($income->start_date).' - '.$income->income_situation;

                            break;

                        default:
                            $from = Helpers::getDateFormat($income->start_date).' - '.Helpers::getDateFormat($income->end_date);

                            break;
                    }

                    $borrower[$name]['employment_history'][$income->income_situation][] =
                        [
                            'record_type' => Helpers::getKindNames($income),
                            'job_title' => $income->job_title,
                            'employer_name' => $income->employer_name,
                            'from' => $from,
                            'employment_situation' => $income->income_situation,
                            'employer_job_status' => $income->employment_job_status,
                            // 'address' => [
                            //         (!empty($address)) ? self::getAddress($address) : null // NOTE: PAYG Income has no address
                            //     ]
                        ];
                }
            }
        }

        // dd($borrower);

        return $borrower;
    }

    public static function getBrokerDetails($application)
    {
        $salesforce = App::make(SalesforceDataController::class);
        $brokerId = self::getBrokerId($application);

        $brokerData = $salesforce->fetchReferralCompanyContactById($brokerId);
        $tenant = str_replace(' ', '', strtolower(getCurrentTenant()));

        if (! empty($brokerData)) {
            $accoutName = $brokerData[0]->Contact_First_Name__c.' '.$brokerData[0]->Contact_Last_Name__c;

            $partner = '';
            $credit_auth_details = null;
            $licensee = null;

            if (isset($brokerData[0]->Partner__c)) {
                // get Partner Name
                $partnerSF = $salesforce->fetchPartnerById($brokerData[0]->Partner__c);

                // get the Legal Entity Name
                if ($partnerSF) {
                    $legal_entity_name = $salesforce->fetchLegalEntityName($partnerSF[0]->Legal_Entity_Name__c);
                }

                $partner = $partnerSF[0];
            }

            if ($partner) {
                if (isset($brokerData[0]->Credit_Rep_or_Employee__c) && $brokerData[0]->Credit_Rep_or_Employee__c == 'Employee') {
                    $credit_auth_details = (isset($partner->Credit_Authority_Number__c)) ? 'Australian Credit License Number: '.$partner->Credit_Authority_Number__c : 'Australian Credit License Number: N/A';
                } else {
                    $credit_auth_details = (isset($brokerData[0]->ACR_Number__c)) ? 'Credit Representative Number: '.$brokerData[0]->ACR_Number__c : 'Credit Representative Number: N/A';
                }

                if (isset($partner->Licensee__c)) {
                    $licensee = [
                        'name' => isset($partner->Licensee_Name__c) ? $partner->Licensee_Name__c : null,
                        'full_address' => isset($partner->Licensee_Full_Address__c) ? $partner->Licensee_Full_Address__c : null,
                        'abn' => isset($partner->Licensee_ABN__c) ? $partner->Licensee_ABN__c : null,
                        'email' => isset($partner->Licensee_Email__c) ? $partner->Licensee_Email__c : null,
                    ];

                    if (isset($partner->Licensee_ACL__c)) {
                        $licensee['number'] = 'Australian Credit License Number: '.$partner->Licensee_ACL__c;
                    }
                }

                // dd($partner);

                return [
                    'account' => [
                        'name' => $accoutName,
                        'partner_name' => isset($partner->Name) ? $partner->Name : null,
                        'full_address' => isset($partner->Full_Address__c) ? $partner->Full_Address__c : null,
                        'credit_auth_details' => $credit_auth_details,
                        'abn' => isset($partner->Partner_ABN1__c) ? $partner->Partner_ABN1__c : null,
                    ],
                    'licensee' => $licensee,
                    'creditType' => data_get($partner, 'Credit_Authority_Type__c'),
                    'legal_entity_name' => isset($legal_entity_name) ? $legal_entity_name[0]->Name : null,
                    'branding_color' => isset($partner->BrandingColour_Primary__c) ? $partner->BrandingColour_Primary__c : config("tenants.{$tenant}.bid.primary_color"),
                    'logo_url' => isset($partner->LogoURL__c) ? $partner->LogoURL__c : config("tenants.{$tenant}.bid.logo_url"),
                    'document_name' => config("tenants.{$tenant}.bid.document_name") ?? null,
                ];
            }
        }
    }

    public static function getYourBroker($application)
    {
        $people = $application->people()->has('parentParts')->get();

        $return_data = [];
        $clients = [];

        foreach ($people as $person) {
            if (! $person->isNonBorrower()) {
                array_push($clients, $person->first_name);
            }
        }

        $return_data['Client Name'] = implode(' and ', $clients);

        $salesforce = App::make(SalesforceDataController::class);
        $brokerId = self::getBrokerId($application);

        $brokerData = $salesforce->fetchReferralCompanyContactById($brokerId);
        $associatedAccount = $salesforce->fetchAccountById($brokerData[0]->Associated_Account__c);

        $return_data['Broker Name'] = (isset($associatedAccount[0]->Name)) ? $associatedAccount[0]->FirstName.' '.$associatedAccount[0]->LastName : '';
        $return_data['Broker Mobile'] = (isset($brokerData[0]->Contact_Mobile1__c)) ? $brokerData[0]->Contact_Mobile1__c : '';

        return $return_data;
    }

    public static function getYourGoals($application)
    {
        $return_data = [];
        $year = $make = $model = '';
        $loan = $application->loan()->first();
        $kind = $loan->kind()->first();

        if ($kind->name == 'Individual' && $loan->personal_loan_reason != null) {
            $return_data['What are you looking to do?'] = 'Obtain an unsecured personal loan';
            $return_data['Immediate Goals and Objectives'] = 'Borrow $ '.number_format($loan->requested_required_loan_amount, 2).' for '.$loan->personal_loan_reason.', without any security being provided.';
        } else {
            if ($kind->name == 'Individual') {
                $purchases = $application->purchases()->first();

                if (! empty($purchases)) {
                    $year = $purchases->year_of_manufacture;
                    $make = $purchases->make;
                    $model = $purchases->model;
                }
                $return_data['What are you looking to do?'] = 'Obtain a secured loan for personal use';
                $return_data['Immediate Goals and Objectives'] = 'Borrow $ '.number_format($loan->requested_required_loan_amount, 2).' to purchase a '.$year.' '.$make.' '.$model;
            }
        }

        return $return_data;
    }

    public static function getSelectedProduct(Application $application, string $lender_type)
    {
        $bid = $application->bid;

        throw_if(
            is_null($bid),
            new RuntimeException("The BID does not exist for this application `{$application->id}`"),
        );

        $bidLender = match ($lender_type) {
            BidLenderType::Primary->value => $bid->primary_lender,
            BidLenderType::Alternative->value => $bid->alternative_lender,
            default => throw new RuntimeException("Invalid lender type: {$lender_type}")
        };

        throw_if(
            is_null($bidLender),
            new RuntimeException("The {$lender_type} BID Lender does not exist for this application `{$application->id}`"),
        );

        $return_data = [];

        $return_data['Lender Name'] = $bidLender->lender_name;
        $return_data['Lender Class'] = $bidLender->lender_logo_class;
        $return_data['Loan Term'] = $bidLender->loan_term.' Months';
        $return_data['Balloon Amount'] = '$ '.number_format((float) $bidLender->balloon_amount, 2);
        $return_data['Estimated Interest Rate'] = number_format((float) $bidLender->customer_rate, 2);
        $return_data['Estimated Repayment'] = '$ '.number_format((float) $bidLender->monthly_payment, 2);
        $return_data['Required Loan Amount'] = '$ '.number_format((float) $bidLender->required_loan_amount, 2);
        $return_data['Loan Fees Amount'] = '$ '.number_format((float) $bidLender->loan_fees_amount, 2);
        $return_data['Total Loan Amount'] = '$ '.number_format((float) $bidLender->total_loan_amount, 2);
        $return_data['Total Cost Range From'] = '$ '.number_format((float) $bidLender->total_cost_range_from, 2);
        $return_data['Total Cost Range To'] = '$ '.number_format((float) $bidLender->total_cost_range_to, 2);

        if ($lender_type == 'Alternative') {
            $return_data['Alternative Summary'] = $bid->alternative_summary;
        }

        return $return_data;
    }

    public static function getRationaleRecommendation($application)
    {
        $bid = $application->bid()->first();
        $return_data = [];

        $return_data['Costs'] = $bid->recommendation_cost;
        $return_data['Your Stated Priorities'] = $bid->recommendation_priorities;
        $return_data['Your Stated Needs and Objectives'] = $bid->recommendation_needs_objectives;
        $return_data['Your Personal Circumstances'] = $bid->recommendation_circumstances;
        $return_data['Other'] = $bid->recommendation_other;

        return $return_data;
    }

    public static function getLoanPreferences($application)
    {
        $bid = $application->bid()->first();
        $loan = $application->loan()->first();
        $kind = $loan->kind()->first();
        $return_data = [];

        $return_data['Lender Preference'] = $bid->client_lender_preference;
        $return_data['Why this Lender?'] = $bid->why_this_lender;
        $return_data['Budgeted Payment Amount'] = '$ '.number_format($loan->budgeted_payment_amount, 2);
        $return_data['Repayment Frequency'] = $loan->requested_payment_frequency;
        $return_data['Preferred Loan Term'] = $loan->requested_term_months.' months';
        $return_data['Balloon Amount'] = '$ '.number_format($loan->requested_balloon, 2);
        $return_data['Additional Payments'] = $bid->client_additional_payments;
        $return_data['When do you need the money/vehicle'] = $bid->client_settlement;
        $return_data['Private sale/dealership sale'] = $loan->sale_type;
        $return_data['Rate your priorities'] = $bid->customer_priorities_ratings;
        $return_data['Other priorities'] = $bid->other_priorities;

        return $return_data;
    }

    public static function getFullTransparencyP1($application)
    {
        $return_data = [];
        $bid = $application->bid;
        $bidLender = $bid->primary_lender;

        $orignation_fee = $bidLender->origination_fee;
        $return_data['Origination Fee'] = '$ '.number_format($orignation_fee, 2);

        $brokerDetails = self::getBrokerDetails($application);

        $return_data['Business Name'] = $brokerDetails['legal_entity_name'];

        return $return_data;
    }

    public static function getFullTransparencyP2($application)
    {
        $return_data = [];
        $bid = $application->bid;
        $bidLender = $bid->primary_lender;

        $originationFeeFinanced = (bool) $application->loan?->origination_fee_financed;
        $requiredLoanAmount = Money::make($bidLender->required_loan_amount ?: 0);
        $originationFee = Money::make($bidLender->origination_fee ?: 0);
        $riskFee = Money::make($bidLender->risk_fee ?: 0);
        $establishmentFee = Money::make($bidLender->establishment_fee ?: 0);
        $ppsrFee = Money::make($bidLender->ppsr_fee ?: 0);
        $otherBankFees = Money::make($application->loan?->actual_other_bank_fees ?: 0);
        $creditAvailableAfter = $originationFeeFinanced ? $requiredLoanAmount->add($originationFee) : $requiredLoanAmount;
        $monthlyAfk = Money::make($bidLender->monthly_account_fee ?: 0);
        $brokerageCommission = Money::make($bidLender->brokerage_commission ?: 0);

        $return_data['Setup and Risk Fees'] = $riskFee->add($establishmentFee)->toDollars();
        $return_data['PPSR Fee'] = $ppsrFee->toDollars();
        $return_data['Other Bank Fees'] = $otherBankFees->toDollars();
        $return_data['Total Bank Fees'] = $riskFee->add($ppsrFee, $establishmentFee, $otherBankFees)->toDollars();
        $return_data['Credit available after all fees'] = $creditAvailableAfter->toDollars();
        $return_data['Monthly AKF'] = $monthlyAfk->toDollars();
        $return_data['Origination Fee'] = $originationFee->toDollars();
        $return_data['Origination Fee Financed'] = $originationFeeFinanced;
        $return_data['Brokerage Commission Estimate'] = $brokerageCommission->toDollars();
        $return_data['Partner Name'] = $bid->referral_partner_name;
        $return_data['Referral Fee Estimate'] = $bid->formatted_referral_fee;

        return $return_data;
    }

    public static function getHowWeCalculated($application)
    {
        $return_data = [];
        $bid = $application->bid;
        $loan = $application->loan()->first();
        $purchases = $application->purchases()->first();
        $bidLender = $bid->primary_lender;

        $otherBankFeesFinanced = (bool) $application->loan?->other_bank_fees_financed;
        $riskFeeFinanced = (bool) $application->loan?->risk_fee_financed;
        $ppsrFeeFinanced = (bool) $application->loan?->ppsr_fee_financed;
        $establishmentFeeFinanced = (bool) $application->loan?->bank_fees_financed;
        $originationFeeFinanced = (bool) $application->loan?->origination_fee_financed;

        $requiredLoanAmount = Money::make($bidLender->required_loan_amount ?: 0);
        $riskFee = $riskFeeFinanced ? Money::make($bidLender->risk_fee ?: 0) : Money::make(0);
        $ppsrFee = $ppsrFeeFinanced ? Money::make($bidLender->ppsr_fee ?: 0) : Money::make(0);
        $establishmentFee = $establishmentFeeFinanced ? Money::make($bidLender->establishment_fee ?: 0) : Money::make(0);
        $otherBankFees = $otherBankFeesFinanced ? Money::make($application->loan?->actual_other_bank_fees ?: 0) : Money::make(0);
        $originationFee = $originationFeeFinanced ? Money::make($bidLender->origination_fee ?: 0) : Money::make(0);
        $requiredLoanAmount = Money::make($bidLender->required_loan_amount ?: 0);

        $totalBankFees = $riskFee->add($ppsrFee, $establishmentFee, $otherBankFees);
        $totalAmountFee = $requiredLoanAmount->add($totalBankFees, $originationFee);

        $return_data['Required Loan Amount'] = $requiredLoanAmount->toDollars();
        $return_data['Total Bank Fees'] = $totalBankFees->toDollars();
        $return_data['Origination Fee'] = $originationFee->toDollars();
        $return_data['Origination Fee Financed'] = $originationFeeFinanced;
        $return_data['Total Amount Financed'] = $totalAmountFee->toDollars();
        $return_data['Preferred Supplier Type'] = $loan->sale_type;
        $return_data['Vehicle Preference Type'] = $bid->asset_preference_type;

        return array_merge(
            self::mapPurchases($purchases),
            $return_data
        );
    }

    private static function getAddress($address)
    {
        return $address->street_number.' '.
            $address->street_name.' '.
            $address->street_type.' '.
            $address->suburb.' '.
            $address->state.' '.
            $address->country;
    }

    private static function getIncomeData($income)
    {
        $data = [];

        if ($income->kind->id == '12-23') { // for No Income
            $data['type'] = Helpers::getKindNames($income);
            $data['situation'] = $income->no_income_reason;
            $data['amount'] = 0;
        } else {
            $data['type'] = Helpers::getKindNames($income);
            $data['situation'] = $income->employment_situation;
            $data['amount'] = $income->net_monthly_amount;
        }

        return $data;
    }

    private static function getNonLivingExpenses(Application $application): array
    {
        return $application->expenses
            ->reject->isLivingExpenses()
            ->map(fn (Expense $expense) => [
                'Type' => $expense->expense_kind?->label,
                'Amount' => Money::make(NormalisePaymentFrequency::make(
                    Frequency::tryFrom($expense->payment_frequency),
                    $expense->payment_amount ?: 0
                )->toMonthly())->toDollars(),
            ])
            ->values()
            ->toArray();
    }

    private static function getLivingExpenses(Application $application): array
    {
        $expense = $application->expenses->first->isLivingExpenses();

        return collect($expense?->only([
            'living_food_and_clothing',
            'living_transport',
            'living_utilities_and_rates',
            'living_lifestyle',
            'living_tv_and_communications',
            'living_child_care_fees',
            'living_family_maintenance',
            'living_insurance',
            'living_education',
            'living_other_living_expenses',
        ]))
            ->map(fn (?float $amount, string $field) => [
                'Type' => Helpers::sanitizeKeys($field, true),
                'Amount' => Money::make($amount)->toDollars(),
            ])
            ->values()
            ->toArray();
    }

    private static function getSumMonthlyTotalExpense($liability)
    {
        $total = 0;

        foreach ($liability->expenses as $expense) {
            $total += self::getFrequencyValue($expense->payment_amount, $expense->payment_frequency);
        }

        return $total;
    }

    private static function getFrequencyValue($paymentAmount, $frequency)
    {
        $frequencyValue = [
            'Annual' => 1,
            'Fortnightly' => 26,
            'Weekly' => 52,
        ];

        if ($frequency === 'Monthly') {
            return $paymentAmount;
        }

        return ($paymentAmount * $frequencyValue[$frequency]) / 12;
    }

    private static function getBrokerId($application)
    {
        $user = $application->owner()->first();

        try {
            $salesforce = App::make(SalesforceDataController::class);

            $broker = $salesforce::fetchBrokerContactById($user->username);
            $brokerId = $broker[0]->Id;

            return $brokerId;
        } catch (Exception $e) {
            throw SalesforceException::relationshipNotFound();
        }
    }

    private static function mapPurchases(?Purchase $purchase): array
    {
        if (empty($purchase)) {
            return [
                'Purchase & Payout Amount' => '$ 0',
                'Deposit & Trade in Amount' => '$ 0',
                'Have found the asset?' => 'No',
            ];
        }

        return [
            'Purchase & Payout Amount' => '$ '.number_format(($purchase->purchase_price + $purchase->payout_amount), 2),
            'Deposit & Trade in Amount' => '$ '.number_format(($purchase->cash_deposit + $purchase->trade_in_amount), 2),
            'Have found the asset?' => YesNo::fromBooleanValue($purchase->isVendorKnown())?->value,
        ];
    }

    private static function getLoanProductName($application)
    {
        $loan = $application->loan()->first();
        $kind = $loan->kind()->first();

        return ($kind->name == 'Individual' && $loan->personal_loan_reason != null) ? 'Personal Loan' : 'Consumer Asset';
    }
}
