<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PepperConsumer
{
    const ESTABLISHMENT_FEE = 499;

    const PPSR = 6.00;

    const MONTHLY_ACCOUNT_FEE = 8.90;

    public static $minimum_broker_fee = 0;

    public static $maximum_broker_fee = 1500;

    public static $private_sale_fee = 600;

    protected $model;

    protected $name = 'Pepper Consumer';

    protected $naf;

    protected $base_rate;

    protected $maximum_rate;

    protected $writing_rate;

    protected $requested_writing_rate;

    protected $actual_term;

    protected $residual_amount;

    protected $asset_category;

    protected $rates;

    protected $row;

    protected $max_allowable_naf;

    protected $max_allowable_ltv;

    protected $vehicle_age;

    protected $requested_age_at_eot;

    protected $applicable_commission_scale;

    protected $actual_broker_fee;

    protected $total_actual_lender_fees;

    protected $hidden_part2;

    protected $table_rate;

    protected $column;

    protected $retail_value;

    protected $commission_term_calc;

    protected $max_age_eot;

    public function __construct(protected $input)
    {
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->input['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? $this->input['customer_discount_rate'] : 0;

        $this->model = QuoteLender::where('name', $this->name)->first();

        if (! Cache::has('PepperConsumerBaseRatesTable')) {
            Cache::put(
                'PepperConsumerBaseRatesTable', DB::connection('quotes')->table('pepper_consumer_base_rates')->get(), 120
            );
        }

        if (! Cache::has('PepperConsumerAllowableResidualsTable')) {
            Cache::put(
                'PepperConsumerAllowableResidualsTable', DB::connection('quotes')->table('pepper_consumer_allowable_residuals')->get(), 120
            );
        }
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getPepperConsumerBaseRatesTable()
    {
        return collect(Cache::get('PepperConsumerBaseRatesTable', function () {
            DB::connection('quotes')->table('pepper_consumer_base_rates')->get();
        }));
    }

    public function getPepperConsumerAllowableResidualsTable()
    {
        return collect(Cache::get('PepperConsumerAllowableResidualsTable', function () {
            DB::connection('quotes')->table('pepper_consumer_allowable_residuals')->get();
        }));
    }

    public function getOutput()
    {
        $input = $this->input; // TODO: refactor - remove the need for this.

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

        $this->retail_value = $this->getRetailValue();
        $this->asset_category = $this->getAssetCategory();
        $this->rates = $this->getRates();
        $this->row = $this->getRow();

        $this->max_age_eot = $this->getMaxAgeEot();
        $this->max_allowable_naf = $this->getMaxAllowableNAF();
        $this->max_allowable_ltv = $this->getMaxAllowableLTV();
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->total_actual_lender_fees = $this->getTotalActualLenderFees();
        $this->naf = $this->getNAF();
        $this->vehicle_age = InputHelper::getVehicleAge($input);
        $this->requested_age_at_eot = InputHelper::getRequestedAgeAtEOT($this->input);
        $this->actual_term = $this->getActualTerm();
        $this->commission_term_calc = $this->getCommissionTermCalc();

        // Quotable?
        $output['quotable'] = 'No';
        $knockouts = $this->getKnockOuts();

        if (! in_array('Fail', $knockouts)) {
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
            'Commission Inc GST' => $this->getCommissionIncGST($this->writing_rate),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            'Risk Fee' => 0,
            'PPSR Fee' => self::PPSR,
        ];

        // Base Rate Payment
        $output['base_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->base_rate,
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->base_rate),
            'Commission Inc GST' => $this->getCommissionIncGST($this->base_rate),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        // Max Rate Payment
        $output['max_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => ($this->input['asset_broker'] == 'Yes') ? $this->maximum_rate : $this->base_rate,
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->maximum_rate),
            'Commission Inc GST' => $this->getCommissionIncGST($this->maximum_rate),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        $output['comparison_rate'] = [
            'Customer Rate' => $this->getComparisonRate(),
        ];

        $output['variables'] = [
            'ppsr' => self::PPSR,
            'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
            'setup_risk_fee' => $this->total_actual_lender_fees - self::PPSR,
        ];

        // dd($output);
        return $output;
    }

    public function getKnockOuts()
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus();
        $knockOuts['Employment'] = $this->getEmploymentKnockOutStatus();
        $knockOuts['Asset'] = $this->getAssetKnockOutStatus();
        $knockOuts['Consumer'] = $this->getConsumerKnockOutStatus();
        $knockOuts['Previous Bankrupt'] = $this->getBankruptKnockOutStatus();
        $knockOuts['Rate'] = $this->getRateKnockOutStatus();
        $knockOuts['Max Loan Size'] = $this->getMaxLoanKnockOutStatus();
        $knockOuts['Refinance'] = $this->getRefinanceKnockOutStatus();
        $knockOuts['LTV'] = $this->getLTVKnockOutStatus();
        $knockOuts['Tier C Marine'] = $this->getTierCMarineKnockOutStatus();
        $knockOuts['Tier C Caravans'] = $this->getTierCCaravanKnockOutStatus();
        $knockOuts['Tier C Off road bikes'] = $this->getTierCOffRoadBikesKnockOutStatus();

        return $knockOuts;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    private function calculateVariables()  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->column = $this->getColumn();
        $this->maximum_rate = $this->getMaximumRate();
        $this->requested_writing_rate = $this->maximum_rate - $this->input['customer_discount_rate'];
        $this->base_rate = $this->getBaseRate();
        $this->writing_rate = $this->getWritingRate();
        $this->residual_amount = $this->getResidualAmount();
        $this->applicable_commission_scale = $this->getApplicableCommissionScale();
    }

    private function getBaseRate()
    {
        return $this->maximum_rate - 2;
    }

    private function getRetailValue()
    {
        return $this->input['vehicle_condition'] == 'New' ? ($this->input['dealer_retail'] ?: 0) : ($this->input['retail_value'] ?: 0);
    }

    private function getMaximumRate()
    {
        // 5.64  =IF(P38=1,G29,IF(P38=3,G31,G30))+D31
        $rate_loading = $this->getRateLoadings();

        if ($this->asset_category == 1) {
            return $this->getBaseMotors() + $rate_loading;
        } elseif ($this->asset_category == 3) {
            return $this->getBaseCaravans() + $rate_loading;
        }

        return $this->getBaseMarineandBikes() + $rate_loading;
    }

    private function getRateLoadings()
    {
        $rateLoadings = [];

        $rateLoadings['Terms > 60%'] = 0;

        if ($this->asset_category != 3 && $this->actual_term > 60) {
            $rateLoadings['Terms > 60%'] = 0.5;
        }

        $rateLoadings['Motorbike discount'] = 0;

        if ($this->getRow() == 'A' && $this->getColumn() == 'New' && $this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            $rateLoadings['Motorbike discount'] = -2.7;
        }

        return array_sum($rateLoadings);
    }

    private function getRequestedRate()
    {
        return ($this->input['asset_broker'] == 'Yes')
                ? $this->maximum_rate - $this->input['customer_discount_rate']
                : $this->maximum_rate - 2;
    }

    private function getWritingRate()
    {
        $requested_writing_rate = $this->getRequestedRate();

        if ($requested_writing_rate > $this->maximum_rate) {
            return $this->maximum_rate;
        }

        if ($requested_writing_rate < $this->base_rate) {
            return $this->base_rate;
        }

        return $requested_writing_rate;
    }

    private function getResidualAmount()
    {
        $residualAmount = min(
            (float) $this->input['balloon_requested'], (float) $this->getMaxAllowableResidual()
        );

        return $residualAmount;
    }

    private function getMaxAllowableResidual()
    {
        $diff = data_get($this->input, 'amount_required') - data_get($this->input, 'payout_amount');
        $maxAmount = max(data_get($this->input, 'vehicle_purchase_price'), $diff);

        return $maxAmount * $this->getResidualAllowedPercentage();
    }

    private function getMonthlyPayment($rate)
    {
        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = $this->residual_amount;
        $fee = self::MONTHLY_ACCOUNT_FEE;

        return CommonHelper::pmt($rate / 12, $nper, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms'])) + $fee;
    }

    private function getColumn()
    {
        if ($this->input['vehicle_condition'] == 'New') {
            return 'New';
        } elseif ($this->vehicle_age < 6) {
            return 'Used 0-5 Yrs';
        } elseif ($this->vehicle_age < 10) {
            return 'Used 6-9 Yrs';
        }

        return 'Used 10+ Yrs';
    }

    private function getBaseMotors()
    {
        $rate_row = $this->getPepperConsumerBaseRatesTable()->where('category', 'Motor Vehicles')
            ->where('tier', $this->row)
            ->where('age', $this->column)
            ->first();

        if (! empty($rate_row)) {
            return $rate_row->rate;
        } else {
            exit('Error Ref: Pepper Consumer cannot find base rate in database');
        }
    }

    private function getBaseMarineandBikes()
    {
        $rate_row = $this->getPepperConsumerBaseRatesTable()->where('category', 'Marine and Motorbikes')
            ->where('tier', $this->row)
            ->where('age', $this->column)
            ->first();

        if (! empty($rate_row)) {
            return $rate_row->rate;
        } else {
            exit('Error Ref: Pepper Consumer cannot find base rate in database');
        }
    }

    private function getBaseCaravans()
    {
        $rate_row = $this->getPepperConsumerBaseRatesTable()->where('category', 'Caravans')
            ->where('tier', $this->row)
            ->where('age', $this->column)
            ->first();

        if (! empty($rate_row)) {
            return $rate_row->rate;
        } else {
            exit('Error Ref: Pepper Consumer cannot find base rate in database');
        }
    }

    private function getTermKnockOutStatus()
    {
        if ($this->actual_term < 12) {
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
            $this->input['term_current_employment'] == '' ||
            ! InputHelper::checkInputValue($this->input, 'term_current_employment')
        ) {
            return 'Pass';
        }
        $threshold = [
            'Full Time' => 3,
            'Part Time' => 6,
            'Casual' => 12,
            'Continuity' => 36,
        ];

        return $this->getEmploymentRequirementsStatus($threshold[$this->input['employment_type']]);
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

    private function getAssetKnockOutStatus()
    {
        if ($this->asset_category > 0) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getAssetCategory()
    {
        $asset[] = 0;

        if ($this->input['asset_type'] == 'Motor Vehicle') {
            $asset[] = 1;
        } elseif ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            $asset[] = 2;
        } elseif ($this->input['sub_asset_type'] == 'Caravan' || $this->input['sub_asset_type'] == 'Camper Trailer' || $this->input['sub_asset_type'] == 'Motorhome') {
            $asset[] = 3;
        } elseif ($this->input['sub_asset_type'] == 'Boat - Trailered' || $this->input['sub_asset_type'] == 'Jetski') {
            $asset[] = 4;
        } elseif ($this->input['sub_asset_type'] == 'Trail Bike - Unregistered') {
            $asset[] = 5;
        }

        return max($asset);
    }

    private function getMaxAllowableNAF()
    {
        $vendorType = ($this->input['vendor_type'] == 'Dealer') ? 'Dealer' : 'Private';
        $vendorTypeTable = $this->vendorTypeTable();
        $rowLookup = $this->getRowLookup();
        $riskGrade = isset($this->rates['Motor Vehicle and Caravans Risk Grade']) ? $this->rates['Motor Vehicle and Caravans Risk Grade'] : '';

        if ($rowLookup != 'N/A' && $riskGrade != '') {
            return $vendorTypeTable[$vendorType][$rowLookup][$riskGrade] ?? 0;
        } else {
            return 0;
        }
    }

    private function getRowLookup()
    {
        switch ($this->asset_category) {
            case 1:
                return 'Motor Vehicles';

            case 2:
                return 'Motor Bikes';

            case 3:
                return 'Caravans';

            case 4:
                return 'Marines';

            case 5:
                return 'Off road Bikes';

            default:
                return 'N/A';
        }
    }

    private function vendorTypeTable()
    {
        return [
            'Dealer' => [
                'Motor Vehicles' => ['A' => 150000, 'B' => 150000, 'C' => 40000],
                'Caravans' => ['A' => 110000, 'B' => 110000, 'C' => 0],
                'Marines' => ['A' => 100000, 'B' => 100000, 'C' => 0],
                'Motor Bikes' => ['A' => 55000, 'B' => 55000, 'C' => 40000],
                'Off road Bikes' => ['A' => 50000, 'B' => 50000, 'C' => 0],
            ],

            'Private' => [
                'Motor Vehicles' => ['A' => 100000, 'B' => 100000, 'C' => 40000],
                'Caravans' => ['A' => 100000, 'B' => 100000, 'C' => 0],
                'Marines' => ['A' => 100000, 'B' => 100000, 'C' => 0],
                'Motor Bikes' => ['A' => 55000, 'B' => 55000, 'C' => 40000],
                'Off road Bikes' => ['A' => 50000, 'B' => 50000, 'C' => 0],
            ],
        ];
    }

    private function getConsumerKnockOutStatus()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getBankruptKnockOutStatus()
    {
        if (
            $this->input['previous_bankrupt'] == 'No' ||
            $this->input['previous_bankrupt'] == ''
        ) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getRateKnockOutStatus()
    {
        if ($this->row == 'N/A') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getRow()
    {
        return $this->getRates()['Risk Grade'];
    }

    private function isPrivate()
    {
        if (strpos($this->input['residential_status'], 'Renter') !== false) {
            return true;
        }

        return false;
    }

    private function getRates()
    {
        $rate = [];

        // Residential Detailed
        if (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes') {
            $rate['Residence Detailed'] = 'Mortgage';
        } elseif ($this->isPrivate()) {
            $rate['Residence Detailed'] = 'Renter';
        } else {
            $rate['Residence Detailed'] = 'Boarder';
        }

        $deposit = (float) ($this->input['deposit']);
        $vehicle_purchase_price = (float) ($this->input['vehicle_purchase_price']);

        if (! empty($deposit)) {
            // echo floatval($this->input['deposit']) . " > " . floatval($this->input['vehicle_purchase_price']);

            if ($deposit > 0 && $vehicle_purchase_price != 0) {
                $rate['Deposit Percentage'] = $deposit / $vehicle_purchase_price;
            } else {
                $rate['Deposit Percentage'] = 0;
            }
        } else {
            $rate['Deposit Percentage'] = 0;
        }

        // Employment Type
        switch ($this->input['employment_type']) {
            case 'Casual':
                $rate['Employment'] = 'C';

                break;

            case 'Part Time':
                $rate['Employment'] = 'B';

                break;

            case 'Full Time':
                $rate['Employment'] = 'A';

                break;

            case 'Self Employed - Sole Trader':
                $rate['Employment'] = 'A';

                break;

            case 'Self Employed - Company':
                $rate['Employment'] = 'A';

                break;

            default:
                $rate['Employment'] = 'A';

                break;
        }

        // Residence Detailed
        switch ($rate['Residence Detailed']) {
            case 'Mortgage':
                $rate['Residential'] = 'A';

                break;

            case 'Renter':
                $rate['Residential'] = 'B';

                break;

            case 'Boarder':
                $rate['Residential'] = 'C';

                break;

            default:
                $rate['Residential'] = 'Error in Residence';

                break;
        }

        // Before Infringements
        if ($rate['Employment'] == 'C' && $rate['Residential'] == 'A') {
            $rate['Before Infringements'] = 2;
        } elseif ($rate['Residential'] == 'C' || $rate['Employment'] == 'C') {
            $rate['Before Infringements'] = 1;
        } elseif ($rate['Residence Detailed'] == 'Renter') {
            $rate['Before Infringements'] = 2;
        } else {
            $rate['Before Infringements'] = 3;
        }

        // Infringements
        if ($this->input['credit_history'] == 'No Infringements') {
            $rate['Infringements'] = 0;
        } elseif ($this->input['credit_history'] == 'Paid Infringements') {
            $rate['Infringements'] = 1;
        } else {
            $rate['Infringements'] = 2;
        }

        // Result (Before infringements - infringements)
        $rate['Result (Before infringements - infringements)'] = max($rate['Before Infringements'] - $rate['Infringements'], 1);

        // Motor Vehicle and Caravans Risk Grade
        if ($rate['Result (Before infringements - infringements)'] == 3) {
            $rate['Motor Vehicle and Caravans Risk Grade'] = 'A';
        } elseif ($rate['Result (Before infringements - infringements)'] == 2) {
            $rate['Motor Vehicle and Caravans Risk Grade'] = 'B';
        } elseif ($this->asset_category == 3) {
            $rate['Motor Vehicle and Caravans Risk Grade'] = 'N/A';
        } else {
            $rate['Motor Vehicle and Caravans Risk Grade'] = 'C';
        }

        // Risk Grade
        if ($rate['Result (Before infringements - infringements)'] == 3) {
            $rate['Risk Grade'] = 'A';
        } elseif ($rate['Result (Before infringements - infringements)'] == 2) {
            $rate['Risk Grade'] = 'B';
        } else {
            $rate['Risk Grade'] = 'C';
        }

        return $rate;
    }

    private function getMaxLoanKnockOutStatus()
    {
        if ($this->naf <= $this->max_allowable_naf) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getRefinanceKnockOutStatus()
    {
        if ($this->input['vendor_type'] == 'Refinance') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getLTVKnockOutStatus()
    {
        if ($this->retail_value == 0.0) {
            return 'Pass';
        }

        if ($this->input['asset_type'] == 'Motor Vehicle') {
            if (($this->max_allowable_ltv + .01) <= $this->getLTVApplicable()) {
                return 'Fail';
            }

            return 'Pass';
        }

        return 'Pass';
    }

    private function getTierCMarineKnockOutStatus()
    {
        if ($this->asset_category == 4 && $this->getRow() == 'C') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getTierCCaravanKnockOutStatus()
    {
        $riskGrade = isset($this->rates['Motor Vehicle and Caravans Risk Grade']) ? $this->rates['Motor Vehicle and Caravans Risk Grade'] : '';

        if ($this->asset_category == 3 && $riskGrade == 'C') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getTierCOffRoadBikesKnockOutStatus()
    {
        if ($this->asset_category == 5 && $this->getRow() == 'C') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getMaxAllowableLTV()
    {
        switch ($this->row) {
            case 'A':
            case 'B':
                return '1.80';

            case 'C':
                return '1.40';

            default:
                break;
        }
    }

    private function getLTVRetail()
    {
        if (! empty($this->naf) && $this->retail_value != 0) {
            return $this->naf / $this->retail_value;
        }

        return 0;
    }

    private function getLTVApplicable()
    {
        return $this->getLTVRetail();
    }

    private function getNAF()
    {
        return $this->input['amount_required'] + $this->actual_broker_fee + $this->total_actual_lender_fees;
    }

    private function getActualBrokerFee()
    {
        return min((float) self::$maximum_broker_fee, (float) $this->input['requested_broker_fee']);
    }

    private function getTotalActualLenderFees()
    {
        if ($this->input['vendor_type'] == 'Private Sale') {
            $lf = self::$private_sale_fee;
        } else {
            $lf = self::ESTABLISHMENT_FEE;
        }

        return (float) $lf + (float) (self::PPSR);
    }

    private function getOversRate()
    {
        switch ($this->row) {
            case 'A':
                return '.90';

            case 'B':
                return '.85';

            default:
                return '.80';
        }
    }

    private function getApplicableCommissionScale()
    {
        /* switch ($this->actual_term)
         {
             case 24:
                 return 0.4;
             case 36:
                 return 0.6;
             case 60:
                 return 1;
             default:
                 return 0.8;
         }*/

        return 1;
    }

    private function getCommissionIncGST($rate)
    {
        $result = 0;

        if ($this->input['asset_broker'] == 'Yes') {
            if ($this->actual_term === 0) {
                $result = 0;
            }

            $hidden_value = $this->getHidden($rate);

            if ($rate < $this->base_rate) {
                $result = $hidden_value;
            } else {
                $result = $hidden_value * $this->getOversRate();
            }

            return $result * 1.1 * $this->applicable_commission_scale;
        }

        return $result;
    }

    private function getCommissionTermCalc()
    {
        if ($this->actual_term > 60) {
            return 60;
        }

        return $this->actual_term;
    }

    private function getActualTerm()
    {
        return $this->getAdjustedAcceptableAgeTerm();
    }

    private function getAdjustedAcceptableAgeTerm()
    {
        if ($this->requested_age_at_eot <= $this->max_age_eot) {
            return $this->input['term_requested'];
        }

        $payment_term = $this->input['term_requested'] / 12;

        return ($payment_term - ($this->requested_age_at_eot - $this->max_age_eot)) * 12;
    }

    private function getHidden($rate)
    {
        $commission_term_calc = $this->commission_term_calc;

        if ($commission_term_calc === 0) {
            return 0;
        }

        if (! isset($this->hidden_part2)) {
            $this->hidden_part2 = CommonHelper::pmt($this->base_rate / 12, $commission_term_calc, $this->naf, 0, CommonHelper::getPaymentTermsType($this->input['payment_terms']));
        }

        return (CommonHelper::pmt($rate / 12, $commission_term_calc, $this->naf, 0, CommonHelper::getPaymentTermsType($this->input['payment_terms'])) - $this->hidden_part2) * $commission_term_calc;
    }

    // ///////////////////////////////////// Residual Guidelines ///////////////////////////////////////
    private function getProductCanHaveBaloon()
    {
        if (($this->asset_category == 1 && $this->vehicle_age <= 5) || ($this->asset_category != 1 && $this->vehicle_age <= 3)) {
            return 'Yes';
        }

        return 'No';
    }

    private function getAgeRow()
    {
        if ($this->asset_category == 1) {
            if ($this->vehicle_age <= 1) {
                return '1 Year';
            }

            if ($this->vehicle_age <= 3) {
                return '2 to 3 Years';
            }

            if ($this->vehicle_age <= 5) {
                return '4 to 5 years';
            }
        } else {
            if ($this->input['vehicle_condition'] == 'New') {
                return 'New';
            }

            return '1 to 3 Years';
        }

        return 'N/A';
    }

    private function getTermColumn()
    {
        if ($this->actual_term > 60) {
            return '>60';
        }

        return $this->actual_term;
    }

    private function getResidualAllowedPercentage()
    {
        if ($this->getProductCanHaveBaloon() == 'Yes' && $this->getAgeRow() != 'N/A') {
            $assetType = [
                1 => 'Motor Vehicle',
                2 => 'Motor Bikes',
                3 => 'Caravan and Marine',
                4 => 'Caravan and Marine',
                5 => 'Trail Bikes',
            ];

            $age = $this->getAgeRow();
            $term = $this->getTermColumn();

            $residualRow = $this->getPepperConsumerAllowableResidualsTable()
                ->where('age', $age)
                ->where('term', $term)
                ->where('asset_type', $assetType[$this->asset_category])
                ->first();

            return (! empty($residualRow)) ? $residualRow->residual : 0;
        }
    }

    private function getSupportingDocs()
    {
        return ['Please check with lender.'];
    }

    private function getMaxAgeEot()
    {
        return ($this->input['asset_type'] == 'Motor Vehicle') ? 20 : 15;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->total_actual_lender_fees;

        return CommonHelper::pmt($this->writing_rate / 12, 60, -$pv, 0, 0) + self::MONTHLY_ACCOUNT_FEE;
    }
}
