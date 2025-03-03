<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Liberty
{
    const PPSR = 10.2;

    public static $commercial_lender_fee = 395;

    public static $equalisation_fees = [
        'A+' => 1.00,
        'A' => 2.00,
        'B+' => 3.00,
        'B' => 9.00,
        'C' => 10.00,
    ];

    public static $max_allowable_ltv = 150;

    protected $model;

    protected $name = 'Liberty';

    protected $naf;

    protected $base_rate;

    protected $vehicle_age;

    protected $risk_grade;

    protected $risk_starting_points;

    protected $risk_employment;

    protected $risk_credit_history;

    protected $risk_score;

    protected $requested_age_at_eot;

    protected $adjusted_age_eot;

    protected $ltv_applicable;

    protected $compare_rates;

    protected $category;

    protected $commission_scaling;

    protected $maximum_rate;

    protected $writing_rate;

    protected $rate_loadings;

    protected $actual_term;

    protected $residual_amount;

    protected $actual_broker_fee;

    protected $monthly_account_fee;

    protected $total_actual_fees;

    protected $maximum_broker_fee;

    protected $consumer_lender_fee;

    public function __construct(protected $input)
    {
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->input['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? $this->input['customer_discount_rate'] : 0;
        $this->model = QuoteLender::where('name', $this->name)->first();

        if (! Cache::has('LibertyLoanSizeTable')) {
            Cache::put(
                'LibertyLoanSizeTable', DB::connection('quotes')->table('liberty_loan_size')->get(), 120
            );
        }

        if (! Cache::has('LibertyBalloonGuidelinesTable')) {
            Cache::put(
                'LibertyBalloonGuidelinesTable', DB::connection('quotes')->table('liberty_balloon_guidelines')->get(), 120
            );
        }

        if (! Cache::has('LibertyCommissionScalingTable')) {
            Cache::put(
                'LibertyCommissionScalingTable', DB::connection('quotes')->table('liberty_commission_scaling')->get(), 120
            );
        }

        if (! Cache::has('LibertyBaseRatesTable')) {
            Cache::put(
                'LibertyBaseRatesTable', DB::connection('quotes')->table('liberty_base_rates')->get(), 120
            );
        }
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getLibertyLoanSizeTable()
    {
        return collect(Cache::get('LibertyLoanSizeTable', function () {
            DB::connection('quotes')->table('liberty_loan_size')->get();
        }));
    }

    public function getLibertyBalloonGuidelinesTable()
    {
        return collect(Cache::get('LibertyBalloonGuidelinesTable', function () {
            DB::connection('quotes')->table('liberty_balloon_guidelines')->get();
        }));
    }

    public function getLibertyCommissionScalingTable()
    {
        return collect(Cache::get('LibertyCommissionScalingTable', function () {
            DB::connection('quotes')->table('liberty_commission_scaling')->get();
        }));
    }

    public function getLibertyBaseRatesTable()
    {
        return collect(Cache::get('LibertyBaseRatesTable', function () {
            DB::connection('quotes')->table('liberty_base_rates')->get();
        }));
    }

    public function getOutput()
    {
        $output['name'] = $this->name;
        $output['logoClass'] = $this->model->logo_class;
        $output['supportingDocs'] = $this->getSupportingDocs();

        $globalKnockOuts = InputHelper::getGlobalKnockOuts($this->input);

        if ($globalKnockOuts) {
            $output['quotable'] = 'No';

            return $output;
        }

        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            // dd($output);
            return $output;
        }

        $this->category = $this->getCategory();
        $this->requested_age_at_eot = InputHelper::getRequestedAgeAtEOT($this->input);
        $this->risk_starting_points = 3;
        $this->setRiskGrade();

        $this->vehicle_age = InputHelper::getVehicleAge($this->input);
        $this->actual_term = $this->getActualTerm();
        $this->adjusted_age_eot = $this->getAdjustedAgeAtEot();
        $this->consumer_lender_fee = $this->getConsumerLenderFee();
        $this->maximum_broker_fee = $this->getMaximumBrokerFee();
        $this->total_actual_fees = $this->getTotalActualFees();
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->naf = $this->getNAF();
        $this->ltv_applicable = $this->getLtvApplicable();

        // Quotable?
        $output['quotable'] = 'No';

        if (! in_array('Fail', $this->getKnockOuts())) {
            $output['quotable'] = 'Yes';
            $this->calculateVariables();
        } else {
            return $output;
        }
        // Actual Payment
        $output['actual_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->writing_rate,
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->writing_rate),
            'Commission Inc GST' => $this->getCommissionIncGst($this->writing_rate, 'actual'),
            'Bank Fees' => $this->total_actual_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => $this->monthly_account_fee,
        ];

        // Base Rate Payment
        $output['base_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->base_rate,
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->base_rate),
            'Commission Inc GST' => ($this->category == 'Commercial') ? $this->getCommissionIncGst($this->base_rate) : 0,
            'Bank Fees' => $this->total_actual_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => $this->monthly_account_fee,
        ];

        // Max Rate Payment
        $output['max_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->getMaxCustomerRate(),
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->getMaxCustomerRate()),
            'Commission Inc GST' => $this->getCommissionIncGst($this->maximum_rate, 'max'),
            'Bank Fees' => $this->total_actual_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => $this->monthly_account_fee,
        ];
        $output['comparison_rate'] = [
            'Customer Rate' => $this->getComparisonRate(),
        ];

        $output['variables'] = [
            'ppsr' => self::PPSR,
            'monthly_account_fee' => $this->monthly_account_fee,
            'setup_risk_fee' => $this->total_actual_fees - self::PPSR,
        ];

        // print_r($output);
        // die();
        // dd($output, $this->getKnockOuts());
        return $output;
    }

    public function getKnockOuts()
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus();
        $knockOuts['Risk Grade'] = $this->getRiskGradeKnockOutStatus();

        if ($knockOuts['Risk Grade'] === 'Fail') {
            return $knockOuts;
        }
        $knockOuts['Employment'] = $this->getEmploymentKnockOutStatus();
        $knockOuts['LTV'] = $this->getLTVKnockOutStatus();
        $knockOuts['Asset Type'] = $this->getAssetTypeKnockOutStatus();
        $knockOuts['Min Loan Size'] = $this->getMinLoanSizeKnockOutStatus();
        $knockOuts['Max Loan Size'] = $this->getMaxLoanSizeKnockOutStatus();
        $knockOuts['Consumer Only'] = $this->getConsumerOnlyKnockOutStatus();
        $knockOuts['Deposit'] = $this->getDepositKnockOutStatus();

        return $knockOuts;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    private function calculateVariables()  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->residual_amount = $this->getResidualAmount();
        $this->rate_loadings = $this->getRateLoadings();
        $this->base_rate = $this->getBaseRate();
        $this->compare_rates = $this->getCompareRates();
        $this->maximum_rate = $this->getMaximumRate();
        $this->monthly_account_fee = $this->getMonthlyAccountFee();

        $this->writing_rate = $this->getWritingRate();
        $this->commission_scaling = $this->getCommissionScaling();
    }

    private function getCategory()
    {
        if ($this->input['loan_product'] === 'Consumer Asset') {
            $category = 'Consumer';
        } else {
            if ($this->input['loan_product'] === 'Commercial Asset') {
                $category = 'Commercial';
            } else {
                $category = null;
            }
        }

        return $category;
    }

    private function getMaxCustomerRate()
    {
        if ($this->category == 'Commercial') {
            return $this->maximum_rate;
        } else {
            return ($this->input['asset_broker'] == 'Yes')
                ? $this->getApplicableMaxRate()
                : $this->getApplicableMaxRate() - 2;
        }
    }

    private function setRiskGrade()
    {
        // =IF(Inputs!C3="Consumer Asset",Q98,IF(OR(Inputs!C19="Mortgage",Inputs!C19="Own Outright"),X25,IF(Inputs!C19="Renter Agent",X33,IF(Inputs!C19="Renter Private",X41,X49))))
        if ($this->category == 'Commercial') {
            if (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes') {
                $this->setAssetBackedRisk();
            } else {
                switch ($this->input['residential_status']) {
                    case 'Renter Agent':
                        $this->setRentingAgentRisk();

                        break;

                    case 'Renter Private':
                        $this->setRentingPrivateRisk();

                        break;

                    default:
                        $this->setBoardingRisk();

                        break;
                }
            }
        } else {
            // =IF(K15="AAA",3,IF(K15="AA",4,IF(K15="A",5,IF(K15="B",6,7))))

            $risk_grade = $this->getConsumerRiskTable();
            $this->risk_grade = $risk_grade['risk_grade'];

            return $this->risk_grade;
        }
    }

    private function setAssetBackedRisk()
    {
        if ($this->input['employment_type'] === 'Full Time' || $this->input['employment_type'] === 'Self Employed - Sole Trader') {
            $this->risk_employment = 0;
        } else {
            $this->risk_employment = 1;
        }

        if ($this->input['credit_history'] === 'No Infringements') {
            $this->risk_credit_history = 0;
        } else {
            if ($this->input['credit_history'] === 'Paid Infringements') {
                $this->risk_credit_history = 1;
            } else {
                $this->risk_credit_history = 2;
            }
        }
        $this->risk_score = $this->risk_starting_points - ($this->risk_employment + $this->risk_credit_history);

        switch ($this->risk_score) {
            case 3:
                $this->risk_grade = 'AAA';

                break;

            case 2:
                $this->risk_grade = 'AA';

                break;

            default:
                $this->risk_grade = 'A';

                break;
        }
    }

    private function setRentingAgentRisk()
    {
        if ($this->input['employment_type'] === 'Full Time' || $this->input['employment_type'] === 'Self Employed - Sole Trader') {
            $this->risk_employment = 0;
        } else {
            $this->risk_employment = 1;
        }

        if ($this->input['credit_history'] === 'No Infringements') {
            $this->risk_credit_history = 0;
        } else {
            $this->risk_credit_history = 1;
        }
        $this->risk_score = $this->risk_starting_points - ($this->risk_employment + $this->risk_credit_history);

        switch ($this->risk_score) {
            case 3:
                $this->risk_grade = 'AA';

                break;

            case 2:
                $this->risk_grade = 'A';

                break;

            default:
                $this->risk_grade = 'B';

                break;
        }
    }

    private function setRentingPrivateRisk()
    {
        if ($this->input['employment_type'] === 'Full Time' || $this->input['employment_type'] === 'Self Employed - Sole Trader') {
            $this->risk_employment = 0;
        } else {
            if ($this->input['employment_type'] === 'Casual') {
                $this->risk_employment = 2;
            } else {
                $this->risk_employment = 1;
            }
        }

        if ($this->input['credit_history'] === 'No Infringements') {
            $this->risk_credit_history = 0;
        } else {
            if ($this->input['credit_history'] === 'Paid Infringements') {
                $this->risk_credit_history = 1;
            } else {
                $this->risk_credit_history = 2;
            }
        }
        $this->risk_score = $this->risk_starting_points - ($this->risk_employment + $this->risk_credit_history);

        switch ($this->risk_score) {
            case 3:
                $this->risk_grade = 'AA';

                break;

            case 2:
                $this->risk_grade = 'A';

                break;

            case 1:
                $this->risk_grade = 'B';

                break;

            case 0:
                $this->risk_grade = 'C';

                break;

            default:
                $this->risk_grade = 'No Quote';

                break;
        }
    }

    private function setBoardingRisk()
    {
        if ($this->input['employment_type'] === 'Part Time' || $this->input['employment_type'] === 'Casual') {
            $this->risk_employment = 1;
        } else {
            $this->risk_employment = 0;
        }

        if ($this->input['credit_history'] === 'No Infringements') {
            $this->risk_credit_history = 0;
        } else {
            if ($this->input['credit_history'] === 'Paid Infringements') {
                $this->risk_credit_history = 1;
            } else {
                $this->risk_credit_history = 2;
            }
        }
        $this->risk_score = $this->risk_starting_points - ($this->risk_employment + $this->risk_credit_history);

        switch ($this->risk_score) {
            case 3:
                $this->risk_grade = 'A';

                break;

            case 2:
                $this->risk_grade = 'B';

                break;

            case 1:
                $this->risk_grade = 'C';

                break;

            default:
                $this->risk_grade = 'No Quote';

                break;
        }
    }

    private function getMaxAgeAtEot()
    {
        return 20;  // Max Age @ EOT
    }

    private function getAccepetableTermBasedOnAgeOfAsset()
    {
        if ($this->requested_age_at_eot < 20) {
            $term = $this->input['term_requested'];
        } else {
            $term = (InputHelper::getTermYears($this->input) - ($this->requested_age_at_eot - $this->getMaxAgeAtEot())) * 12;
        }

        return $term;
    }

    private function getMaxTermBasedOnProfile()
    {
        // if ($this->risk_grade === 'A' || $this->risk_grade === 'B' || $this->risk_grade === 'C')
        // {
        //     return 60;
        // }
        // return 84;
        if ($this->risk_grade === 'AAA' || $this->risk_grade === 'AA') {
            return 84;
        }

        return 60;
    }

    private function getAdjustedAgeAtEot()
    {
        return $this->actual_term / 12 + $this->vehicle_age;
    }

    private function getMonthlyPayment($rate)
    {
        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = ($this->residual_amount) ? $this->residual_amount : 0;
        $fee = $this->monthly_account_fee;

        return CommonHelper::pmt($rate / 12, $nper, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms'])) + ($fee);
    }

    private function getResidualAmount()
    {
        $max_allowed = $this->getMaxAllowableResidual();
        $residualAmount = min(
            (float) $this->input['balloon_requested'], (float) $max_allowed
        );

        return $residualAmount;
    }

    private function getMaxAllowableResidual()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle') {
            return $this->getBalloonGuidelinesMotorVehicle() * $this->naf;
        } elseif (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer'])) {
            return $this->getBalloonGuidelinesCaravan() * $this->naf;
        }

        return 0;
    }

    private function getBalloonGuidelinesMotorVehicle()
    {
        if ($this->risk_grade === 'AA') {
            if ($this->adjusted_age_eot <= 8) {
                $row = ($this->vehicle_age <= 2) ? 'All AA plus AAA Commercial <=2y' : 'All AA plus AAA Commercial > 2 yrs';
            } else {
                $row = 'A B C or Age Too High';
            }
        } else {
            $row = ($this->risk_grade === 'AAA' && $this->vehicle_age <= 5) ? 'Consumer AAA <=5yrs' : 'A B C or Age Too High';
        }

        switch ((int) ($this->actual_term)) {
            case 12:
                $term = '12';

                break;

            case 24:
                $term = '24';

                break;

            case 36:
                $term = '36';

                break;

            case 48:
                $term = '48';

                break;

            case 60:
                $term = '60';

                break;

            default:
                $term = '>60';

                break;
        }

        $rate = $this->getLibertyBalloonGuidelinesTable()
            ->where('row', $row)
            ->where('term', $term)
            ->first();

        return ! empty($rate) ? $rate->balloon_rate : 0;
    }

    private function getBalloonGuidelinesCaravan()
    {
        if ($this->requested_age_at_eot < 8) {
            if ($this->actual_term == 60) {
                return 0.3;
            } elseif ($this->actual_term == 48) {
                return 0.35;
            } elseif ($this->actual_term == 36) {
                return 0.4;
            }
        }

        return 0;
    }

    private function getActualTerm()
    {
        return min($this->getAccepetableTermBasedOnAgeOfAsset(), $this->getMaxTermBasedOnProfile());
    }

    private function getTermKnockOutStatus()
    {
        if ($this->actual_term < 1) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getRiskGradeKnockOutStatus()
    {
        if ($this->risk_grade === 'No Quote') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getEmploymentKnockOutStatus()
    {
        if (
            $this->input['employment_type'] == '' ||
            $this->input['employment_type'] == 'Self Employed - Sole Trader' ||
            $this->input['employment_type'] == 'Self Employed - Company' ||
            ! InputHelper::checkInputValue($this->input, 'term_current_employment')
        ) {
            return 'Pass';
        }
        $threshold = [
            'Full Time' => 3,
            'Part Time' => 6,
            'Casual' => 12,
        ];

        return $this->getEmploymentRequirementsStatus($threshold[$this->input['employment_type']]);
    }

    private function getLTVKnockOutStatus()
    {
        if (self::$max_allowable_ltv < $this->ltv_applicable) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getAssetTypeKnockOutStatus()
    {
        return ($this->input['asset_type'] == 'Motor Vehicle' || in_array($this->input['sub_asset_type'], ['Camper Trailer', 'Caravan'])) ? 'Pass' : 'Fail';
    }

    private function getMinLoanSizeKnockOutStatus()
    {
        if ($this->naf < 5000) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getMaxLoanSizeKnockOutStatus()
    {
        if (($this->input['asset_type'] == 'Motor Vehicle' && $this->naf > $this->getMaxLoanSize())
            || (in_array($this->input['sub_asset_type'], ['Camper Trailer', 'Caravan']) && $this->naf > $this->getLoanSizeCaravans())
        ) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getConsumerOnlyKnockOutStatus()
    {
        return ($this->input['loan_product'] === 'Consumer Asset') ? 'Pass' : 'Fail';
    }

    private function getEmploymentRequirementsStatus(int $threshold)
    {
        if ($this->input['term_current_employment'] < $threshold) {
            $term_entered = (int) ($this->input['term_current_employment'] +
                (($this->input['gap_between_jobs'] < 5) ? $this->input['term_previous_employment'] : 0));

            if ($term_entered > ($threshold - 1)) {
                return 'Pass';
            }

            return 'Fail';
        }

        return 'Pass';
    }

    private function getDepositKnockOutStatus()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle'
            || (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes')
            || (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer']) && $this->getDepositPercentage() > 2.5)
        ) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getNAF()
    {
        return $this->input['amount_required'] +
                $this->total_actual_fees +
                $this->actual_broker_fee;
    }

    private function getActualBrokerFee()
    {
        if ($this->input['requested_broker_fee'] > $this->maximum_broker_fee) {
            return $this->maximum_broker_fee;
        }

        return $this->input['requested_broker_fee'];
    }

    private function getTotalActualFees()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return $this->consumer_lender_fee + $this->getEqualisationFee() + self::PPSR;
        }

        if ($this->input['loan_product'] == 'Commercial Asset') {
            return self::$commercial_lender_fee + $this->getEqualisationFee() + self::PPSR;
        }

        return 0;
    }

    private function getBaseRate()
    {
        // new =IF(Inputs!C3="Commercial Asset",E67,(L91-2%))
        // old  =E67

        /* if ($this->category === 'Consumer')
         {
             if ($this->risk_grade === 'AAA')
             {
                 if (empty($this->input['retail_value']) || empty($this->input['']) || $this->ltv_applicable < 1)
                 {
                     $row = 'DRIVE LTV < 100%';
                 } else
                 {
                     if ($this->ltv_applicable < 1.3)
                     {
                         $row = 'DRIVE LTV 100% to 130%';
                     } else
                     {
                         $row = 'DRIVE LTV 131% to 150%';
                     }
                 }
             } else
             {
                 $row = 'DRIVE LTV 100% to 130%';
             }

             $base_rate = $this->getLibertyBaseRatesTable()
                             ->where('category', $this->category)
                             ->where('row', $row)
                             ->where('risk_grade', $this->risk_grade)
                             ->first()
                     ->rate;
             return $base_rate + $this->rate_loadings;
         } */

        if ($this->category === 'Commercial') {
            // =IF(Inputs!C3="Commercial Asset",E67,(L91-2%))

            if ($this->risk_grade === 'AAA' || $this->risk_grade === 'AA') {
                if ($this->getCommercialProduct() === 'Star') {
                    $row = 'Star, Start Up, & Replacement';
                } else {
                    $row = 'Nova';
                }
            } else {
                $row = 'Star, Start Up, & Replacement';
            }
            // print_r($this->risk_grade);

            $base_rate = $this->getLibertyBaseRatesTable()
                ->where('category', $this->category)
                ->where('row', $row)
                ->where('risk_grade', $this->risk_grade)
                ->first()
                ->rate;

            return $base_rate + $this->rate_loadings;
        } else {
            // print_r($this->getApplicableMaxRate());
            // print_r($this->getApplicableMaxRate());

            return $this->getApplicableMaxRate() - 2.00;
        }
    }

    private function getWritingRate()
    {
        if ($this->category === 'Commercial') {
            $len = count($this->compare_rates);

            for ($i = 0; $i < $len; $i++) {
                $rate = $this->compare_rates[$len - 1 - $i];

                if ($rate != 0 && $this->input['requested_writing_rate'] > $rate) {
                    return $rate;
                }
            }

            return $this->base_rate;
        } else {
            return $this->getActualRate();
        }
    }

    private function getCommissionIncGst($rate, $type = null)
    {
        switch ($type) {
            case 'actual':
                $commission = ($this->category == 'Commercial')
                    ? $this->naf * $this->getCommissionRate($rate) / 100 * $this->commission_scaling
                    : $this->getActualCommission();

                break;

            case 'max':
                $commission = ($this->category == 'Commercial')
                    ? $this->maximum_rate
                    : (($this->input['asset_broker'] == 'Yes')
                        ? $this->getApplicableMaxCommission()
                        : 0);

                break;

            default:
                $commission = 0;

                break;
        }

        return $commission * 1.1;
    }

    private function getCompareRates()
    {
        $rates = [];

        for ($i = 0; $i <= 10; $i++) {
            if ($i === 7) {
                if ($this->risk_grade === 'AAA') {
                    break;
                }
            }

            if ($this->base_rate + $i > 30) {
                $rates[] = 0;
            } else {
                $rates[] = $this->base_rate + $i;
            }
        }

        return $rates;
    }

    private function getMaximumRate()
    {
        return max($this->compare_rates);
    }

    private function getEqualisationFee()
    {
        $rate = 0;

        if ($this->risk_grade === 'A+') {
            $rate = self::$equalisation_fees['A+'];
        }

        if ($this->risk_grade === 'A') {
            $rate = self::$equalisation_fees['A'];
        }

        if ($this->risk_grade === 'B') {
            $rate = self::$equalisation_fees['B'];
        }

        if ($this->risk_grade === 'B+') {
            $rate = self::$equalisation_fees['B+'];
        }

        if ($this->risk_grade === 'C') {
            $rate = self::$equalisation_fees['C'];
        }

        return $this->input['amount_required'] * $rate / 100;
    }

    private function getLtvTrade()
    {
        if (empty($this->input['trade_value'])) {
            return 0;
        }

        return $this->naf / $this->input['trade_value'];
    }

    private function getLtvRetail()
    {
        if (empty($this->input['retail_value']) || $this->input['retail_value'] == 0) {
            return 0;
        }

        return $this->naf / $this->input['retail_value'];
    }

    private function getLtvApplicable()
    {
        if ($this->vehicle_age < 10) {
            return $this->getLtvRetail();
        }

        return $this->getLtvTrade();
    }

    private function getMaxLoanSize()
    {
        if ($this->input['loan_product'] === 'Consumer Asset') {
            if (empty($this->input['client_age']) || $this->input['client_age'] >= 23) {
                $applicable_row = 'Consumer >= 23 yrs old';
            } else {
                $applicable_row = 'Consumer <23 yrs old';
            }
        } else {
            if ($this->getCommercialProduct() === 'Nova') {
                $applicable_row = 'Nova';
            } else {
                $applicable_row = 'Commercial Star';
            }
        }

        // =IF(K15="AAA",3,IF(K15="AA",4,IF(OR(K15="B",K15="C"),6,5)))
        $max_loan_size = $this->getLibertyLoanSizeTable()
            ->where('applicable_row', $applicable_row)
            ->where('risk_grade', $this->risk_grade)
            ->first();

        return ! empty($max_loan_size) ? $max_loan_size->loan_size : 0;
    }

    private function getCommercialProduct()
    {
        if ($this->input['business_income_verification_method'] === 'Self Declaration') {
            return 'Nova';
        }

        return 'Star';
    }

    private function getMonthlyAccountFee()
    {
        return ($this->naf >= 10000) ? 10 : 15;
    }

    private function getCommissionScaling()
    {
        if ($this->actual_term > 59) {
            $comms_row = '60 +';
        } else {
            if ($this->actual_term > 47) {
                $comms_row = '48';
            } else {
                if ($this->actual_term > 35) {
                    $comms_row = '36';
                } else {
                    $comms_row = '24';
                }
            }
        }

        if ($this->risk_grade === 'AAA' || $this->risk_grade === 'AA') {
            $comms_column = $this->risk_grade;
        } else {
            $comms_column = 'Other';
        }

        $commission_scaling = $this->getLibertyCommissionScalingTable()
            ->where('term', $comms_row)
            ->where('risk_grade', $comms_column)
            ->first()
            ->commission_scaling;

        return $commission_scaling;
    }

    private function getCommissionRate($rate)
    {
        $commission_rate = $rate - $this->base_rate;

        return $commission_rate;
    }

    private function getRateLoadings()
    {
        if ($this->input['loan_product'] === 'Commercial Asset') {
            if ($this->vehicle_age < 5) {
                $rate1 = 0;
            } else {
                if ($this->risk_grade === 'AA') {
                    $rate1 = 1.50;
                } else {
                    if ($this->risk_grade === 'A') {
                        $rate1 = 2.00;
                    } else {
                        if ($this->risk_grade === 'B') {
                            $rate1 = 3.00;
                        } else {
                            if ($this->risk_grade === 'C') {
                                $rate1 = 4.00;
                            } else {
                                $rate1 = 0;
                            }
                        }
                    }
                }
                // $row = 'Rate Add - Vehicle 5 yrs or older';
                // $rate1 = $this->getLibertyBaseRatesTable()
                //                 ->where('row', $row)
                //                 ->where('risk_grade', $this->risk_grade)
                //                 ->first()
                //         ->rate;
            }
        } else {
            $rate1 = 0;
        }

        if ($this->residual_amount > 0) {
            // $row = 'Rate Add - Balloon';
            // $rate2 = $this->getLibertyBaseRatesTable()
            //                 ->where('row', $row)
            //                 ->where('risk_grade', $this->risk_grade)
            //                 ->first()
            //         ->rate;

            $rate2 = 0.10;
        } else {
            $rate2 = 0;
        }

        $ltvApplicable = $this->getLtvApplicable();

        if ($ltvApplicable < 121) {
            $rate3 = 0;
        } elseif ($ltvApplicable > 120 && $ltvApplicable < 135) {
            $rate3 = 0.15;
        } else {
            $rate3 = 0.3;
        }

        return $rate1 + $rate2 + $rate3;
    }

    private function getSupportingDocs()
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return [
                'Privacy Consent',
                'ID & Medicare Card',
            ];
        } else {
            return [
                'Privacy Consent',
                'Interview Guide (supplied by PLS)',
                'Last 2 pay slips',
                'ID and Medicare Card',
            ];
        }
    }

    /*********************** Consumer Risk Table ***********************/

    // Employment Type
    // =IF(Inputs!C85="Casual",IF(Inputs!C27<700,4,3),1)
    private function getConsumerRiskTable()
    {
        $risk = [];

        // employment type
        if ($this->input['employment_type'] == 'Casual') {
            if ($this->input['credit_score_range'] < 700) {
                $risk['employment_type'] = 4;
            } else {
                $risk['employment_type'] = 3;
            }
        } else {
            $risk['employment_type'] = 1;
        }

        // employment term
        if (isset($this->input['term_current_employment']) && isset($this->input['term_previous_employment'])) {
            $total_employment_term = (float) ($this->input['term_current_employment'] ?: 0) + ($this->input['term_previous_employment'] ?: 0);

            if (($this->input['term_current_employment'] == 0 && $this->input['term_previous_employment'] == 0) ||
                ($this->input['term_current_employment'] == '' && $this->input['term_previous_employment'] == '')
            ) {
                $risk['employment_term'] = 1;
            } elseif ($this->input['term_current_employment'] >= 6 && $total_employment_term >= 36) {
                $risk['employment_term'] = 1;
            } elseif ($total_employment_term >= 36) {
                $risk['employment_term'] = 2;
            } else {
                $risk['employment_term'] = 4;
            }
        } else {
            $risk['employment_term'] = 1;
        }

        if ($this->input['credit_score_range'] >= 741) {
            $risk['credit_score_range'] = 1;
        } elseif ($this->input['credit_score_range'] >= 621 || $this->input['credit_score_range'] == 0) {
            $risk['credit_score_range'] = 2;
        } elseif ($this->input['credit_score_range'] >= 461) {
            $risk['credit_score_range'] = 3;
        } else {
            $risk['credit_score_range'] = 4;
        }

        // credit history=IF(Inputs!C86="No Infringements",1,IF(Inputs!C86="Paid Infringements",3,4))
        if ($this->input['previous_bankrupt'] == 'Yes') {
            $risk['credit_history'] = 4;
        } elseif ($this->input['credit_history'] == 'No Infringements') {
            $risk['credit_history'] = 0;
        } elseif ($this->input['credit_history'] == 'Paid Infringements') {
            $risk['credit_history'] = 3;
        } else {
            $risk['credit_history'] = 4;
        }

        // SCORE BEFORE RESIDENCE
        $risk['score_before_residence_type'] = min($risk['employment_type'], $risk['employment_term'], $risk['credit_score_range']) + $risk['credit_history'];

        // Residence Type
        if (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes') {
            if (isset($this->input['term_current_residential']) && $this->input['term_current_residential'] <= 24) {
                $risk['residence_type'] = ($this->input['term_current_residential'] != 0) ? 1 : 0;
            } else {
                $risk['residence_type'] = 0;
            }
        } elseif ($this->input['residential_status'] == 'Renter Agent') {
            $risk['residence_type'] = 1;
        } elseif ($this->input['residential_status'] == 'Renter Private' || $this->input['residential_status'] == 'Employer Provided') {
            $risk['residence_type'] = 2;
        } else {
            $risk['residence_type'] = 3;
        }

        // Credit Score Add on
        if ($risk['residence_type'] == 0) {
            $risk['credit_score_add_on'] = $risk['credit_score_range'];
        } else {
            $risk['credit_score_add_on'] = $risk['credit_score_range'] + 1;
        }

        // SCORE AFTER RESIDENCE
        $risk['score_after_residence_type'] = $risk['credit_score_add_on'] + $risk['residence_type'];

        // Risk Grade Lookup
        $risk['risk_grade_lookup'] = min($risk['score_after_residence_type'], 6);

        // Risk Grade =VLOOKUP(Q97,P101:Q106,2,FALSE)
        $lookup = [1 => 'AAA', 2 => 'AA', 3 => 'A+', 4 => 'A', 5 => 'B', 6 => 'C'];

        $risk['risk_grade'] = $lookup[$risk['risk_grade_lookup']];

        return $risk;
    }// end of risk table

    private function getApplicableColumn()
    {
        $risk = $this->getConsumerRiskTable();

        // print_r($risk['score_after_residence_type']);

        // die();

        $risk_grade = $risk['score_after_residence_type'] + 2;

        switch ($risk_grade) {
            case 3:
                return 'AAA';

            case 4:
                return 'AA';

            case 5:
                return 'A+';

            case 6:
                return 'A';

            case 7:
                return 'B+';

            case 8:
                return 'B';

            case 9:
                return 'C';

            default:
                // code...
                break;
        }
    }

    private function getApplicableRowAge()
    {
        // =IF(Inputs!C14="New","a",IF(Inputs!F15<5,"b",IF(Inputs!F15<10,"c","d")))
        if ($this->input['vehicle_condition'] == 'New') {
            return 'New Vehicles';
        } elseif ($this->vehicle_age < 5) {
            return 'Used - 0-4 Years';
        } elseif ($this->vehicle_age < 10) {
            return 'Used - 5-9 Years';
        } else {
            return 'Used - 10+ Years';
        }
    }

    private function getApplicableRowTerm($category)
    {
        // =IF(K42>=60,"a",IF(K42>=48,"b",IF(K42>=36,"c","d")))
        if ($this->actual_term >= 60) {
            $rate = ($category != 'Consumer Commission Scaling') ? 'New Vehicles' : '60+ months';
        } elseif ($this->actual_term >= 48) {
            $rate = ($category != 'Consumer Commission Scaling') ? 'Used - 0-4 Years' : '48 months';
        } elseif ($this->actual_term >= 36) {
            $rate = ($category != 'Consumer Commission Scaling') ? 'Used - 5-9 Years' : '36 months';
        } else {
            $rate = ($category != 'Consumer Commission Scaling') ? 'Used - 10+ Years' : '24 months';
        }

        return $rate;
    }

    private function getElectricVehicleDiscount()
    {
        return (data_get($this->input, 'electric_vehicle') !== 'No') ? .25 : 0;
    }

    private function getApplicableMaxRate()
    {
        $row = $this->getApplicableRowAge();
        $risk_grade = $this->getApplicableColumn();
        $category = ($this->input['asset_type'] == 'Motor Vehicle')
                    ? 'Consumer'
                    : (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer']) ? 'Consumer Caravans' : null);

        $rate = $this->getLibertyBaseRatesTable()
            ->where('category', $category)
            ->where('row', $row)
            ->where('risk_grade', $risk_grade)
            ->first();

        return ! empty($rate) ? $rate->rate - $this->getElectricVehicleDiscount() : 0;
    }

    private function getRequestedRate()
    {
        return $this->getApplicableMaxRate() - $this->input['customer_discount_rate'];
    }

    private function getRateDiscountApplied()
    {
        $max_rate = $this->getApplicableMaxRate();
        $requested_writing_rate = $this->getRequestedRate();
        // print_r($max_rate );
        // die();

        // =IF(L92>=L91,0%,IF(L92<=(L91-2%),2%,(L91-L92)))
        if ($requested_writing_rate >= $max_rate) {
            return 0;
        } elseif ($requested_writing_rate <= ($max_rate - 2)) {
            return 2;
        } else {
            return $max_rate - $requested_writing_rate;
        }
    }

    private function getActualRate()
    {
        return ($this->input['asset_broker'] == 'Yes')
            ? $this->getApplicableMaxRate() - $this->getRateDiscountApplied()
            : $this->getApplicableMaxRate() - 2;
    }

    private function getApplicableMaxCommissionRate()
    {
        $category = ($this->input['asset_type'] == 'Motor Vehicle')
                    ? 'Consumer Commission - Percentage of NAF'
                    : (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer']) ? 'Consumer Caravan Commission - Percentage of NAF' : null);

        $row = $this->getApplicableRowAge();
        $risk_grade = $this->getApplicableColumn();

        // print_r($row); echo "<br />";
        // print_r($risk_grade); echo "<br />";

        $rate = $this->getLibertyBaseRatesTable()
            ->where('category', $category)
            ->where('row', $row)
            ->where('risk_grade', $risk_grade)
            ->first();

        return ! empty($rate) ? $rate->rate : 0;
    }

    private function getCommissionDiscountApplied()
    {
        return ($this->input['asset_broker'] == 'Yes')
            ? ($this->getRateDiscountApplied() / 2) * 100
            : 100;
    }

    private function getPercentageCommissionAvailable()
    {
        // =100%-L97
        // print_r($this->getCommissionDiscountApplied());
        $rate = 100 - $this->getCommissionDiscountApplied();

        return $rate;
    }

    private function getApplicableCommission()
    {
        // print_r($this->naf); echo "<br />";
        // print_r($this->getApplicableMaxCommissionRate());
        // echo "<br />";
        // =(K52*L96)*L98
        $naf = ($this->naf * $this->getApplicableMaxCommissionRate()) / 100;
        $rate = ($naf * $this->getPercentageCommissionAvailable()) / 100;

        // print_r($rate);
        // die();
        return $rate;
    }

    private function getFairValueMultiplier()
    {
        if ($this->input['asset_type'] != 'Motor Vehicle') {
            return 100.00;
        }

        $category = 'Consumer Commission Scaling';
        $row = $this->getApplicableRowTerm($category);
        $risk_grade = $this->getApplicableColumn();

        $rate = $this->getLibertyBaseRatesTable()
            ->where('category', $category)
            ->where('row', $row)
            ->where('risk_grade', $risk_grade)
            ->first()
            ->rate;

        return $rate;
    }

    private function getApplicableMaxCommission()
    {
        // =(L96*K52)*L100
        $rate = (($this->getApplicableMaxCommissionRate() * $this->naf) / 100) * ($this->getFairValueMultiplier() / 100);

        return $rate;
    }

    private function getActualCommission()
    {
        // print_r($this->getApplicableCommission());
        // die();
        // =L99*L100
        return $this->getApplicableCommission() * ($this->getFairValueMultiplier() / 100);
    }

    private function getConsumerLenderFee()
    {
        return ($this->input['asset_type'] == 'Motor Vehicle') ? 545 : 595;
    }

    private function getMaximumBrokerFee()
    {
        return 1950;
    }

    private function getLoanSizeCaravans()
    {
        if ($this->risk_grade == 'AAA') {
            return 150000;
        } elseif ($this->risk_grade == 'AA') {
            return 75000;
        } elseif ($this->risk_grade == 'A+') {
            return 50000;
        }

        return 0;
    }

    private function getDepositPercentage()
    {
        return ($this->input['deposit'] + $this->input['trade_in_amount'] - $this->input['payout_amount']) / $this->input['vehicle_purchase_price'] * 100;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->total_actual_fees;

        return CommonHelper::pmt($this->writing_rate / 12, 60, -$pv, 0, 0) + $this->monthly_account_fee;
    }
}
