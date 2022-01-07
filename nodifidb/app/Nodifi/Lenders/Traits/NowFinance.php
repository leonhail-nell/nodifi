<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\LenderHelpers;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;

use Carbon\Carbon;

trait NowFinance
{
    public function getOriginationFeeCriteria($amount)
    {
        switch ($amount) {
            case $amount >= 5000 && $amount <= 7999:
                return 550;
            break;

            case $amount >= 8000 && $amount <= 9999:
                return 880;
            break;

            case $amount >= 10000 && $amount <= 19999:
                return 990;
            break;

            case $amount >= 20000 && $amount <= 50000:
                return 1650;
            break;

            // 50001+
            default:
                return 1990;
            break;
        }
    }
    
    public function getApplicantDetails($applicants, $enums)
    {
        $applicantDetails = [];
        $ctr = 0;
        foreach ($applicants as $applicant) {
            $prefix = ($ctr > 0) ? "partner_" : "";
            
            $occupancies = $applicant->occupancies()->get()->sortByDesc('start_date');
            $curr_occupancy = $this->getCurrentOccupancy($applicant->occupancies()->get());
            $curr_income = $this->getCurrentIncome($applicant->incomes()->get());
            $addresses = $this->getAddresses($occupancies, $enums, $prefix);
            
            $details = [
                $prefix."first_name" => $applicant->first_name,
                $prefix."middle_name" => $applicant->middle_name,
                $prefix."last_name" => $applicant->last_name,
                $prefix."dob" => Carbon::createFromFormat('Y-m-d H:i:s', $applicant->date_of_birth)->format('Y-m-d'),
                $prefix."gender" => $enums['gender'][$applicant->gender],
                $prefix."mobile_phone" => $applicant->mobile_phone,
                $prefix."email" => $applicant->email,
                
                $prefix."residential_status" => $enums['residential_status'][$curr_occupancy->residential_situation],
                $prefix."marital_status" => $enums['marital_status'][$applicant->marital_status],
                $prefix."dependents" => $applicant->number_of_dependants,
                $prefix."employment_status" => $enums['employment_status'][$curr_income->employment_job_status],
                $prefix."primary_id_type" => $this->getPrimaryIdType($applicant),
                $prefix."passport_number" => $applicant->passport_number,
                $prefix."passport_expiry_date" => (!empty($applicant->passport_expiry)) ? Carbon::createFromFormat('Y-m-d H:i:s', $applicant->passport_expiry)->format('Y-m-d') : "",
                $prefix."driver_licence_number" => $applicant->drivers_licence_number,
                $prefix."driver_licence_expires_at" => (!empty($applicant->drivers_licence_expiry)) ? Carbon::createFromFormat('Y-m-d H:i:s', $applicant->drivers_licence_expiry)->format('Y-m-d') : "",
                $prefix."driver_licence_origin_state_code" => $enums['state'][$applicant->drivers_licence_state]   
            ];
            
            $applicantDetails = array_merge($applicantDetails, $details, $addresses);
            
            $ctr++;
        }
        
        return $applicantDetails;
    }
    
    public function getNumberOfDebts($loan_purpose, $liabilities)
    {
        if($loan_purpose == "Debt Consolidation"){
            return $liabilities->where("to_be_paid_out","Yes")->count();
        }
        
        return 0;
    }
    
    public function getDebtsDetails($liabilities)
    {
        $liabilities = $liabilities->where("to_be_paid_out","Yes");
        $debtsDetails = [];
        $ctr = 1;
        
        foreach ($liabilities as $liability) {
            
            $details = [
                "debt_payee_".$ctr => $liability->kind->name,
                "debt_amount_".$ctr => $liability->amount_owing
            ];
            
            $debtsDetails = array_merge($debtsDetails, $details);
            $ctr++;
        }
        
        return $debtsDetails;
    }
    
    public function getApplicantEmployerDetails($applicants, $enums)
    {
        $ctr = 0;
        $applicantEmployerDetails = [];
        foreach ($applicants as $applicant) {
            $prefix = ($ctr > 0) ? "partner_" : "";
            $incomes = $applicant->incomes()->get();
            
            $employerIncomeDetails = $this->getEmployerIncomeDetails($incomes,$enums,$prefix);
            
            $details = [
                $prefix."duration_months"=> $this->getDurationMonths($incomes,'current'),
                $prefix."previous_duration_months"=> $this->getDurationMonths($incomes,'previous'),
            ];
            
            $applicantEmployerDetails = array_merge($applicantEmployerDetails, $details, $employerIncomeDetails);
            
            $ctr++;
        }
        
        return $applicantEmployerDetails;
        
    }
    
    public function getCurrentOccupancy($occupancies)
    {
        return ProxyHelpers::getCurrentOccupancy($occupancies);
    }
    
    public function getCurrentIncome($incomes)
    {
        return ProxyHelpers::getCurrentIncome($incomes);
    }
    
    public function getDurationMonths($incomes,$situation)
    {
        if($situation == "current"){
            return floor(ProxyHelpers::getTimeInEmploymentMonths($incomes));
        } else {
            return floor(ProxyHelpers::getTimeInPreviousEmploymentMonths($incomes));
        }
    }
    
    public function getEmployerIncomeDetails($incomes, $enums, $prefix)
    {
        $details[$prefix.'other_income_after_tax'] = 0;
        
        foreach ($incomes as $income) {
            if(in_array($income->kind->name,['PAYG Employment','Self-Employed'])){
                
                $employmentStatus = $enums['employment_status'][$income->employment_job_status];
                
                $situation = ($income->income_situation == "Previous") ? "previous_" : "";
                
                $details[$prefix.$situation.'job_description'] = $income->job_title;
                $details[$prefix.$situation.'employer_name'] = $income->employer_name;
                $details[$prefix.$situation.'employment_status'] = $employmentStatus;
                
                if($employmentStatus == "self_employed"){
                    $details[$prefix.$situation.'employer_australian_business_number'] = $income->abn;
                } else {
                    $details[$prefix.$situation.'employer_primary_contact_phone_number'] = $income->employment_contact_phone;
                }
                
                if($employmentStatus == "other"){
                    $details[$prefix.$situation.'other_employment_description'] = $income->kind->name;
                }
                
                $incomeAfterTax = $this->getIncomeAfterTax($income->net_income, $income->overtime_pay_monthly_net, $income->work_allowance_net_monthly, $income->income_period);
                
                $details[$prefix.'income_after_tax'] = $incomeAfterTax;
                $details[$prefix.'income_frequency'] = $enums['income_frequency'][$income->income_period];
                  
                
            } else {
                
                if($income->income_situation == "Secondary"){
                    if(!empty($income->net_income)){
                        $details[$prefix.'other_income_after_tax'] += round($income->net_income);
                        $details[$prefix.'other_income_frequency'] = $enums['income_frequency'][$income->income_period];
                        $details[$prefix.'other_income_description'] = "Secondary Income";
                    }
                }
                
                $incomeAfterTax = $this->getIncomeAfterTax($income->net_income, $income->overtime_pay_monthly_net, $income->work_allowance_net_monthly, $income->income_period);
                
                $details[$prefix.'income_after_tax'] = $incomeAfterTax;
                $details[$prefix.'income_frequency'] = $enums['income_frequency'][$income->income_period];
                
                $annualBonus = (empty($income->net_monthly_amount)) ? 0 : round($income->bonus_monthly_net/$income->net_monthly_amount);
                
                $sic = (empty($income->net_monthly_amount)) ? 0 :round($income->commission_monthly_net/$income->net_monthly_amount);
                
                $details[$prefix.'annual_bonus'] = $annualBonus;
                $details[$prefix.'sales_incentive_commission'] = $sic;
                
            }
        }
        
        return $details;
    }
    
    public function getIncomeAfterTax($netIncome, $overtimePayMonthlyNet, $workAllowanceNetMonthly, $incomePeriod){
        
        $frequencyValue = [
            "Monthly" => 1,
            "Fortnightly" => 2.165,
            "Weekly" => 4.333
        ];
        
        return round($netIncome + ($overtimePayMonthlyNet/$frequencyValue[$incomePeriod]) + ($workAllowanceNetMonthly/$frequencyValue[$incomePeriod]));
        
    }
    
    public function getLivingExpensesDetails($expenses, $enums)
    {
        $details = [
            "general_wellbeing" => 0,
            "residence_cost" => 0,
            "transport_insurance" => 0,
            "other_living_expenses" => 0,
            "monthly_rental_repayments" => 0
            
        ];
        
        foreach ($expenses as $expense) {
            
            $details['general_wellbeing'] += ($expense->living_food_and_clothing + $expense->living_lifestyle + $expense->living_insurance);
            
            $details['residence_cost'] += ($expense->living_utilities_and_rates + $expense->living_tv_and_communications + $expense->living_insurance);
            
            $details['transport_insurance'] += $expense->living_transport;
            
            $details['other_living_expenses'] += ($expense->living_child_care_fees + $expense->living_family_maintenance + $expense->living_education + $expense->living_other_living_expenses);
            
            if(in_array($expense->kind->name,$enums['monthly_rental_repayments'])){
                $details['monthly_rental_repayments'] += $expense->payment_amount;
            }
        }
        
        return $details;
    }
    
    public function getAccommodationExpensesDetails($liabilities, $enums)
    {
        $details = [
            "mortgage_repayment_periodic_amount" => 0,
            "credit_card_limit" => 0,
            "credit_card_balance" => 0,
            "other_loan_repayment_periodic_amount" => 0,
            "other_loan_current_balance" => 0,
            "mortgage_current_balance" => 0
        ];
        
        foreach ($liabilities as $liability) {
            
            if(in_array($liability->kind->name,$enums['mortgage_repayment_periodic_amount'])){
                $expenses = $liability->expenses()->pluck('payment_amount')->toArray();
                $details['mortgage_repayment_periodic_amount'] += array_sum($expenses);
            }
            
            if(in_array($liability->kind->name,$enums['credit_card_limit'])){
                $details['credit_card_limit'] += $liability->credit_limit;
            }
            
            if(in_array($liability->kind->name,$enums['credit_card_balance'])){
                $details['credit_card_balance'] += $liability->amount_owing;
            }
            
            if(in_array($liability->kind->name,$enums['other_loan_repayment_periodic_amount'])){
                $expenses = $liability->expenses()->pluck('payment_amount')->toArray();
                $details['other_loan_repayment_periodic_amount'] += array_sum($expenses);
            }
            
            if(in_array($liability->kind->name,$enums['other_loan_current_balance'])){
                $details['other_loan_current_balance'] += $liability->amount_owing;
            }
            
            if(in_array($liability->kind->name,$enums['mortgage_current_balance'])){
                $details['mortgage_current_balance'] += $liability->amount_owing;
            }
            
        }
        
        return $details;
    }
    
    public function getPrimaryIdType($person)
    {
        if(!empty($person->drivers_licence_number)){
            return "driver_licence";
        } else {
            return "passport";
        }
    }
    
    public function getAddresses($occupancies, $enums, $prefix)
    {
        $excludedFields = ['id','application_id','location_id','created_at','updated_at'];
       
        $addresses[$prefix.'length_residence'] = $this->getLengthResidence($occupancies);
        
        $occupancies = $occupancies->take(2);
        
        foreach ($occupancies as $occupancy) {

            if ($occupancy->occupancy_situation == 'Current') {
                
                $address = $occupancy->address->makeHidden($excludedFields);
                $fullAddress = implode(" ",$address->toArray());
                $street_type = in_array(strtoupper($address->street_type), $enums['street']) ? strtoupper($address->street_type) : "STREET";
                
                $currAddresses = [
                    $prefix."address" => $fullAddress,
                    $prefix."current_unit_number" => "",
                    $prefix."current_street_number" => $address->street_number,
                    $prefix."current_street_name" => $address->street_name,
                    $prefix."current_street_type" => $street_type,
                    $prefix."current_postcode" => $address->postcode,
                    $prefix."current_suburb" => $address->suburb,
                    $prefix."current_state" => $enums['state'][$address->state],
                    $prefix."current_country" => $address->country
                ];
                
                $addresses = array_merge($addresses,$currAddresses);

            } else {

                // NOTE: gets the recently previous address
                $address = $occupancy->address->makeHidden($excludedFields);
                $fullAddress = implode(" ",$address->toArray());
                $street_type = in_array(strtoupper($address->street_type), $enums['street']) ? strtoupper($address->street_type) : "STREET";
                
                $prevAddresses = [
                    $prefix."previous_address" => $fullAddress,
                    $prefix."previous_unit_number" => "",
                    $prefix."previous_street_number" => $address->street_number,
                    $prefix."previous_street_name" => $address->street_name,
                    $prefix."previous_street_type" => $street_type,
                    $prefix."previous_postcode" => $address->postcode,
                    $prefix."previous_suburb" => $address->suburb,
                    $prefix."previous_state" => $enums['state'][$address->state],
                    $prefix."previous_country" => $address->country
                ];
                
                $addresses = array_merge($addresses,$prevAddresses);
                
            }
        }
        
        return $addresses;
    }
    
    public function getLengthResidence($occupancies)
    {
        $termCurrentResidential = ProxyHelpers::getTermCurrentResidential($occupancies);
        $termPreviousResidential = ProxyHelpers::getTermPreviousResidential($occupancies);
        
        return ($termCurrentResidential + $termPreviousResidential);
    }
    
    public function getTermCommitments($params)
    {
        list($application,$termGroup,$termSlugs,$isJointApp) = $params;
        
        $terms = LenderHelpers::getTermsPerLender($termGroup);
        $commitments = $application->commitments;
        $commitedTerms = LenderHelpers::getCommitedTermPerLender($commitments, $terms);
        $applicationType = ($isJointApp) ? 'joint' : 'individual';
        
        return [
            "accuracy_acknowledgement"=> LenderHelpers::getCommitment($commitedTerms, $termSlugs['accuracy_acknowledgement'][$applicationType]),
            "privacy_consent_provided"=> LenderHelpers::getCommitment($commitedTerms, $termSlugs['accuracy_acknowledgement'][$applicationType]),
            "discretionary_expenses_acknowledgement"=> LenderHelpers::getCommitment($commitedTerms, $termSlugs['accuracy_acknowledgement'][$applicationType]),
            "electronic_communication_acknowledgement"=> LenderHelpers::getCommitment($commitedTerms, $termSlugs['accuracy_acknowledgement'][$applicationType]),
            "equifax_ve_acknowledgement"=> LenderHelpers::getCommitment($commitedTerms, $termSlugs['accuracy_acknowledgement'][$applicationType]),
        ];
        
    }
    
    public function getTermSlugsPerApplicationType()
    {
        return [
            $termSlugs['accuracy_acknowledgement'][$type],
            $termSlugs['privacy_consent_provided'][$type],
            $termSlugs['discretionary_expenses_acknowledgement'][$type],
            $termSlugs['electronic_communication_acknowledgement'][$type],
            $termSlugs['equifax_ve_acknowledgement'][$type]
        ];
    }
    
}
