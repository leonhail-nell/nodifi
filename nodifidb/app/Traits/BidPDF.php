<?php

namespace App\Traits;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\BidPDFHelpers as Helpers;
use App\Http\Helpers\SalesforceApi\SalesforceException;
use Exception;
use Illuminate\Support\Facades\App;

trait BidPDF
{
    private static function getAddress($address)
    {
        return $address->street_number.' '.
            $address->street_name.' '.
            $address->street_type.' '.
            $address->suburb.' '.
            $address->state.' '.
            $address->country;
    }

    public static function getApplicants($application)
    {
        $people = $application->people()->has('parentParts')->get();

        foreach ($people as $person) {
            $primary_address = $person->occupancies()
                                        ->where('occupancy_situation', 'Current')
                                        ->first()->address()->first();

            if ($person->isNonBorrower()) {
                $borrower['non-borrower'][] = [
                            'firstname' => $person->first_name,
                            'lastname' => $person->last_name,
                            'address' => self::getAddress($primary_address),
                            ];
            } else {
                $borrower['borrower'][] = [
                            'firstname' => $person->first_name,
                            'lastname' => $person->last_name,
                            'address' => self::getAddress($primary_address),
                            ];
            }
        }

        return $borrower;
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
                    'Type'        => $data['type'],
                    'Who'         => $income->people->pluck('first_name')->implode(', '),
                    'Frequency'   => 'Monthly',
                    'Amount'      => '$ '.number_format($amount, 2),
                ];
            } else {
                if (isset($resultData[$primaryPerson][$income->id])) {
                    continue;
                }

                $resultData[$applicantName][$income->id] = [
                    'Type'        => $data['type'],
                    'Who'         => $applicantName,
                    'Frequency'   => 'Monthly',
                    'Amount'      => '$ '.number_format($amount, 2),
                ];
            }
            $totalIncome += $amount;
        }

        $resultData['Monthly Total'] = '$ '.number_format($totalIncome, 2);

        return $resultData;
    }

    public static function getExpenses($application)
    {
        $expenses = $application->expenses()->get();

        $return_data = [];
        $total_expense = 0;

        $convertedExpenses = self::convertWeeklyToMonthlyExpenses($expenses->toArray());
        $mergedExpenses = self::getSumLivingExpensesData($convertedExpenses);

        foreach ($mergedExpenses as $key => $value) {
            $exp = [
                'Type'      => $key,
                'Amount'    => '$ '.number_format($value, 2),
            ];

            $total_expense += $value;
            array_push($return_data, $exp);
        }

        $return_data['Monthly Total'] = '$ '.number_format($total_expense, 2);

        // dd($return_data);

        return $return_data;
    }

    private static function getSumLivingExpensesData($expenses)
    {
        $data = [];

        array_walk_recursive($expenses, function ($item, $key) use (&$data) {
            if (substr($key, 0, 6) == 'living') {
                $key = Helpers::sanitizeKeys($key, true);
                $data[$key] = isset($data[$key]) ? $item + $data[$key] : $item;
            }
        });

        // dd($data);

        return $data;
    }

    private static function convertWeeklyToMonthlyExpenses($expenses)
    {
        return array_map(function ($expense) {
            if ($expense['payment_frequency'] == 'Weekly') {
                $expense['living_food_and_clothing'] = $expense['living_food_and_clothing'] * 4;
                $expense['living_transport'] = $expense['living_transport'] * 4;
                $expense['living_utilities_and_rates'] = $expense['living_utilities_and_rates'] * 4;
                $expense['living_lifestyle'] = $expense['living_lifestyle'] * 4;
                $expense['living_tv_and_communications'] = $expense['living_tv_and_communications'] * 4;
                $expense['living_child_care_fees'] = $expense['living_child_care_fees'] * 4;
                $expense['living_family_maintenance'] = $expense['living_family_maintenance'] * 4;
                $expense['living_insurance'] = $expense['living_insurance'] * 4;
                $expense['living_education'] = $expense['living_education'] * 4;
                $expense['living_other_living_expenses'] = $expense['living_other_living_expenses'] * 4;
            }

            return $expense;
        }, $expenses);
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
                    'Type'      => Helpers::getKindNames($asset),
                    'Who'       => $asset->people->pluck('first_name')->implode(', '),
                    'Value'     => '$ '.number_format($asset->asset_value, 2),
                ];
            } else {
                if (isset($resultData[$primaryPerson][$asset->id])) {
                    continue;
                }

                $resultData[$applicantName][$asset->id] = [
                    'Type'      => Helpers::getKindNames($asset),
                    'Who'       => $applicantName,
                    'Value'     => '$ '.number_format($asset->asset_value, 2),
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
                    'Type'                      => Helpers::getKindNames($liability),
                    'Who'                       => $liability->people->pluck('first_name')->implode(', '),
                    'Financial Institution'     => $liability->financial_institution,
                    'Amount Owing'              => '$ '.number_format($liability->amount_owing, 2),
                    'Credit Limit'              => '$ '.number_format($liability->credit_limit, 2),
                    'Monthly Payment'           => '$ '.number_format($monthlyExpenses, 2),
                    'TBPO'                      => $liability->to_be_paid_out,
                ];
            } else {
                if (isset($resultData[$primaryPerson][$liability->id])) {
                    continue;
                }

                $resultData[$applicantName][$liability->id] = [
                    'Type'                      => Helpers::getKindNames($liability),
                    'Who'                       => $applicantName,
                    'Financial Institution'     => $liability->financial_institution,
                    'Amount Owing'              => '$ '.number_format($liability->amount_owing, 2),
                    'Credit Limit'              => '$ '.number_format($liability->credit_limit, 2),
                    'Monthly Payment'           => '$ '.number_format($monthlyExpenses, 2),
                    'TBPO'                      => $liability->to_be_paid_out,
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

    public static function getBorrowerSummary($application)
    {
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
                    $address = $occupancy->address()->first();

                    $residential_status = $occupancy->occupancy_situation;
                    $date = ($residential_status == 'Current') ? Helpers::getDateFormat($occupancy->start_date) : Helpers::getDateFormat($occupancy->start_date).' - '.Helpers::getDateFormat($occupancy->end_date);

                    $borrower[$name]['address_history'][] = ['address' => self::getAddress($address), 'date' => $date, 'status' => $residential_status];
                }

                //employment history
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

        return  $borrower;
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
            throw new SalesforceException('Bid generation failed. Salesforce relationship not found for user.', 404);
        }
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
                //get Partner Name
                $partnerSF = $salesforce->fetchPartnerById($brokerData[0]->Partner__c);

                //get the Legal Entity Name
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
                    'legal_entity_name' => isset($legal_entity_name) ? $legal_entity_name[0]->Name : null,
                    'branding_color' => isset($partner->BrandingColour_Primary__c) ? $partner->BrandingColour_Primary__c : config("tenants.$tenant.bid.primary_color"),
                    'logo_url' => isset($partner->LogoURL__c) ? $partner->LogoURL__c : config("tenants.$tenant.bid.logo_url"),
                    'document_name' => config("tenants.$tenant.bid.document_name") ?? null,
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
                    $year = $purchases->year;
                    $make = $purchases->make;
                    $model = $purchases->model;
                }
                $return_data['What are you looking to do?'] = 'Obtain a secured loan for personal use';
                $return_data['Immediate Goals and Objectives'] = 'Borrow $ '.number_format($loan->requested_required_loan_amount, 2).' to purchase a '.$year.' '.$make.' '.$model;
            }
        }

        return $return_data;
    }

    public static function getSelectedProduct($application, $lender_type = null)
    {
        $bid = $application->bid()->first();
        $return_data = [];

        $bidLender = $bid->bidLenders()
                            ->where('lender_type', $lender_type)
                            ->first();

        $return_data['Lender Name'] = $bidLender->lender_name;
        $return_data['Lender Class'] = $bidLender->lender_logo_class;
        $return_data['Loan Term'] = $bidLender->loan_term.' Months';
        $return_data['Balloon Amount'] = '$ '.number_format($bidLender->balloon_amount, 2);
        $return_data['Estimated Interest Rate'] = number_format($bidLender->customer_rate, 2);
        $return_data['Estimated Repayment'] = '$ '.number_format($bidLender->monthly_payment, 2);
        $return_data['Required Loan Amount'] = '$ '.number_format($bidLender->required_loan_amount, 2);
        $return_data['Loan Fees Amount'] = '$ '.number_format($bidLender->loan_fees_amount, 2);
        $return_data['Total Loan Amount'] = '$ '.number_format($bidLender->total_loan_amount, 2);
        $return_data['Total Cost Range From'] = '$ '.number_format($bidLender->total_cost_range_from, 2);
        $return_data['Total Cost Range To'] = '$ '.number_format($bidLender->total_cost_range_to, 2);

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
        $bid = $application->bid()->first();
        $loan = $application->loan()->first();
        $bidLender = $bid->bidLenders()
                            ->where('lender_type', 'Primary')
                            ->first();

        $orignation_fee = $bidLender->origination_fee;
        $return_data['Origination Fee'] = '$ '.number_format($orignation_fee, 2);

        $brokerDetails = self::getBrokerDetails($application);

        $return_data['Business Name'] = $brokerDetails['legal_entity_name'];

        return $return_data;
    }

    public static function getFullTransparencyP2($application)
    {
        $return_data = [];
        $bid = $application->bid()->first();
        $loan = $application->loan()->first();
        $bidLender = $bid->bidLenders()
                            ->where('lender_type', 'Primary')
                            ->first();

        $setup_risk_fees = $bidLender->risk_fee + $bidLender->establishment_fee;
        $ppsr_fee = $bidLender->ppsr_fee;
        $total_bank_fees = ($bidLender->risk_fee + $bidLender->ppsr_fee + $bidLender->establishment_fee);
        $credit_available_after = number_format($bidLender->required_loan_amount, 2);
        $monthly_afk = $bidLender->monthly_account_fee;
        $origination_fee = $bidLender->origination_fee;
        $brokerage_commission = $bidLender->brokerage_commission;

        $return_data['Setup and Risk Fees'] = '$ '.number_format($setup_risk_fees, 2);
        $return_data['PPSR Fee'] = '$ '.number_format($ppsr_fee, 2);
        $return_data['Total Bank Fees'] = '$ '.number_format($total_bank_fees, 2);
        $return_data['Credit available after all fees'] = '$ '.$credit_available_after;
        $return_data['Monthly AKF'] = '$ '.number_format($monthly_afk, 2);
        $return_data['Origination Fee'] = '$ '.number_format($origination_fee, 2);
        $return_data['Brokerage Commission Estimate'] = '$ '.number_format($brokerage_commission, 2);
        $return_data['Partner Name'] = $bid->referral_partner_name;
        $return_data['Referral Fee Estimate'] = '$ '.number_format($bid->referral_fee_estimate, 2);

        return $return_data;
    }

    public static function getHowWeCalculated($application)
    {
        $return_data = [];
        $bid = $application->bid()->first();
        $loan = $application->loan()->first();
        $purchases = $application->purchases()->first();
        $bidLender = $bid->bidLenders()
                            ->where('lender_type', 'Primary')
                            ->first();

        $required_loan_amount = number_format($bidLender->required_loan_amount, 2);
        $total_bank_fees = ($bidLender->risk_fee + $bidLender->ppsr_fee + $bidLender->establishment_fee);
        $origination_fee = $bidLender->origination_fee;
        $total_amount_fee = ($bidLender->required_loan_amount + $total_bank_fees + $origination_fee);

        if (! empty($purchases)) {
            $return_data['Purchase & Payout Amount'] = '$ '.number_format(($purchases->purchase_price + $purchases->payout_amount), 2);
            $return_data['Deposit & Trade in Amount'] = '$ '.number_format(($purchases->cash_deposit + $purchases->trade_in_amount), 2);
        } else {
            $return_data['Purchase & Payout Amount'] = '$ 0';
            $return_data['Deposit & Trade in Amount'] = '$ 0';
        }
        $return_data['Required Loan Amount'] = '$ '.$required_loan_amount;
        $return_data['Total Bank Fees'] = '$ '.number_format($total_bank_fees, 2);
        $return_data['Origination Fee'] = '$ '.number_format($origination_fee, 2);
        $return_data['Total Amount Financed'] = '$ '.number_format($total_amount_fee, 2);
        $return_data['Preferred Supplier Type'] = $loan->sale_type;
        $return_data['Have found the asset?'] = ($bid->client_found_asset == 1) ? 'Yes' : 'No';
        $return_data['Vehicle Preference Type'] = $bid->asset_preference_type;

        return $return_data;
    }

    private static function getOwnership($application)
    {
        $people = $application->people();

        return ($people->count() > 1) ? 'Joint' : $people->first()->first_name;
    }

    private static function getLoanProductName($application)
    {
        $loan = $application->loan()->first();
        $kind = $loan->kind()->first();

        return ($kind->name == 'Individual' && $loan->personal_loan_reason != null) ? 'Personal Loan' : 'Consumer Asset';
    }
}
