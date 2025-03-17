<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Helpers\Quote;
use App\Quotes\Models\QuoteLender;
use App\Quotes\Models\QuoteLenderVariable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AMMF
{
    const MONTHLY_ACCOUNT_FEE = 5;

    const PPSR = 6;

    const ESTABLISHMENT_FEE = 495;

    const ESTABLISHMENT_FEE_BOAT_TRAILERED = 495;

    protected $model;

    protected $name = 'AMMF';

    protected $criteria_rate;

    protected $naf;

    protected $base_rate;

    protected $maximum_rate;

    protected $writing_rate;

    protected $requested_writing_rate;

    protected $actual_term;

    protected $residual_amount;

    protected $applicable_commission_scale;

    protected $actual_broker_fee;

    protected $total_actual_lender_fees;

    protected $customer_rate;

    protected $actual_comm_ex_gst;

    protected $max_comm_ex_gst;

    protected $hidden_part2;

    protected $table_rate;

    protected $comm_percentage;

    protected $actual_rate;

    public function __construct(protected $input)
    {
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->input['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? $this->input['customer_discount_rate'] : 0;
        $this->model = QuoteLender::where('name', $this->name)->first();

        Cache::put(
            'AMMFAllowableResidualsTable',
            DB::connection('quotes')->table('ammf_allowable_residuals')->get(),
            120
        );
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getAMMFAllowableResidualsTable()
    {
        return collect(Cache::get('AMMFAllowableResidualsTable', function () {
            DB::connection('quotes')->table('ammf_allowable_residuals')->get();
        }));
    }

    public function getOutput()
    {
        $output['name'] = $this->name;
        $output['logoClass'] = QuoteLender::where('name', $this->name)->value('logo_class');
        $output['supportingDocs'] = $this->getSupportingDocs();

        $globalKnockOuts = InputHelper::getGlobalKnockOuts($this->input);
        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($globalKnockOuts) {
            $output['quotable'] = 'No';

            return $output;
        }

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            return $output;
        }

        $this->naf = $this->getNAF();
        $this->criteria_rate = $this->getCriteriaRate();
        $this->table_rate = $this->getTableRate();

        $this->input = $this->getCommisionPercentage();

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
            'Customer Rate' => $this->getActualCustomerRate(),
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->getActualCustomerRate()),
            'Commission Inc GST' => $this->getCommissionIncGST($this->writing_rate, 'actual'),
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
            'Commission Inc GST' => $this->getCommissionIncGST($this->base_rate, 'base'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        // Max Rate Payment
        $output['max_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->getMaxCustomerRate(),
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->maximum_rate),
            'Commission Inc GST' => $this->getCommissionIncGST($this->maximum_rate, 'max'),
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

        return $output;
    }

    public function getKnockOuts()
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus();
        $knockOuts['Credit History'] = $this->getCreditHistoryKnockOutStatus();
        $knockOuts['Employment'] = $this->getEmploymentKnockOutStatus();
        $knockOuts['Loan Size'] = $this->getLoanSizeKnockOutStatus(); // Min Loan Size $1500
        $knockOuts['Ex Bankrupt'] = $this->getBankruptKnockOutStatus();
        $knockOuts['Asset Type'] = $this->getAssetTypeKnockOutStatus();
        $knockOuts['Sale Type'] = $this->getSaleTypeKnockOutStatus();
        $knockOuts['Self Declaration Rule'] = ($this->input['loan_product'] == 'Consumer Asset')
            ? 'Pass'
            : (($this->isSelfDec() || $this->input['business_income_verification_method'] == 'Lite Documentation') ? $this->getLowDocRules() : 'Pass');

        return $knockOuts;
    }

    public function isSelfDec()
    {
        return $this->input['business_income_verification_method'] == 'Self Declaration';
    }

    public function getLowDocRules()
    {
        $rules = 0;

        if ($this->input['abn_registered_term'] < 3) { // ABN 3 years
            $rules += 1;
        }

        if ($this->naf > 50000) { // Loan amount above $50,000
            $rules += 1;
        }

        if ((! in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) && $this->input['property_owner'] != 'Yes') && ($this->getDeposit() * 100) < 25) { // If non-prop owner - 25% deposit
            $rules += 1;
        }

        if ($this->input['gst_registered_term'] <= 0) { // GST 1 day
            $rules += 1;
        }

        if (in_array($this->input['sub_asset_type'], ['Motorbike - Road Registered', 'Trail Bike - Unregistered']) && $this->getRequestedAgeEOT() > 12) { // Motorbikes - 12 years EOT
            $rules += 1;
        }

        if (in_array($this->input['sub_asset_type'], ['Boat - Trailered', 'Boat - Moared']) && $this->getRequestedAgeEOT() > 20) { // Boats - 20 years EOT
            $rules += 1;
        }

        if (in_array($this->input['credit_history'], ['Paid Infringements', 'Unpaid Infringements']) || $this->input['previous_bankrupt'] == 'Yes') { // Clean credit only
            $rules += 1;
        }

        return ($rules != 0) ? 'Fail' : 'Pass';
    }

    public function getRequestedAgeEOT()
    {
        return InputHelper::getRequestedAgeAtEOT($this->input);
    }

    public function getDeposit()
    {
        return ($this->input['deposit'] + $this->input['trade_in_amount'] - $this->input['payout_amount']) / $this->input['vehicle_purchase_price'];
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getCriteriaRate(): string
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return 'Standard';
        }

        return match (true) {
            empty($this->input['credit_score_range']) => 'Standard',
            $this->input['credit_score_range'] < 500 => 'Limited',
            $this->input['credit_score_range'] < 675 => 'Standard',
            $this->input['credit_score_range'] < 800 => 'Prime',
            default => 'Prime Plus'
        };
    }

    private function calculateVariables()  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->base_rate = $this->getBaseRate();
        $this->maximum_rate = $this->getMaximumRate();
        $this->requested_writing_rate = $this->getRequestedRate();
        $this->writing_rate = $this->getWritingRate();
        $this->actual_term = $this->getActualTerm();

        $this->customer_rate = $this->getCustomerRate();

        $this->actual_comm_ex_gst = $this->getActualCommissionExGST();

        $this->max_comm_ex_gst = $this->getMaxCommissionExGST();

        $this->residual_amount = $this->getResidualAmount();

        $this->applicable_commission_scale = $this->getApplicableCommissionScale();
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->total_actual_lender_fees = $this->getTotalActualFees();
    }

    private function getActualCustomerRate()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return $this->customer_rate;
        }

        return (InputHelper::checkInputValue($this->input, 'requested_writing_rate'))
            ? $this->writing_rate : $this->getCalculationTable()['rate_in_comms'];
    }

    private function getActualCommissionExGST()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return $this->getCardedCommission() * $this->getCommissionMultiplier();
        }

        return 0;
    }

    private function getMaxCommissionExGST()
    {
        return $this->getCardedCommission('max') * $this->getCommissionMultiplier();
    }

    private function getLoanSizeColumn()
    {
        if ($this->input['amount_required'] < 35000) {
            return 'Under $35,000';
        } elseif ($this->input['amount_required'] < 500000) {
            return 'Over $35,000';
        } else {
            return '$500,000 to $999,999';
        }
    }

    private function getHidden($rate)
    {
        $commission_term_calc = $this->actual_term;

        if ($commission_term_calc === 0) {
            return 0;
        }

        if (! isset($this->hidden_part2)) {
            $this->hidden_part2 = CommonHelper::pmt($this->base_rate / 12, $commission_term_calc, $this->naf, $this->residual_amount, CommonHelper::getPaymentTermsType($this->input['payment_terms']));
        }

        return (CommonHelper::pmt($rate / 12, $commission_term_calc, $this->naf, $this->residual_amount, CommonHelper::getPaymentTermsType($this->input['payment_terms'])) - $this->hidden_part2) * $this->actual_term;
    }

    private function getApplicableCommissionScale()
    {
        switch ($this->actual_term) {
            case 24:
                return 0.4;

            case 36:
                return 0.6;

            case 60:
                return 1;

            default:
                return 0.8;
        }
    }

    private function getOversRate()
    {
        /* switch ($this->criteria_rate)
         {
             case 'Standard':
                 return 0.5;
             case 'Prime':
                 return 0.7;
             case 'Prime Plus':
                 return 0.75;
         } */

        return 0.7;
    }

    // =IF(Inputs!C3="Commerical Asset",((IF(H25=0,0,IF(H22<H19,H26,(H26)*H24)))*1.1)*H33,D51*1.1)
    private function getCommissionIncGST($rate, $type = null)
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            if ($this->actual_term == 0) {
                return 0;
            }

            if ($type == 'actual') {
                if (! InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                    return $this->getCalculationTable()['actual_requested'] * $this->applicable_commission_scale * 1.1;
                }
            }

            $hidden_value = $this->getHidden($rate);

            $result = ($rate < $this->base_rate) ? $hidden_value : $hidden_value * $this->getOversRate();

            return $result * 1.1 * $this->applicable_commission_scale;
        } else {
            switch ($type) {
                case 'max':
                    return ($this->input['asset_broker'] == 'Yes') ? 1.1 * $this->max_comm_ex_gst : 0;

                case 'actual':
                    return 1.1 * $this->actual_comm_ex_gst;

                default:
                    return 0;
            }
        }
    }

    private function getMonthlyPayment($rate)
    {
        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = $this->residual_amount;
        $fee = self::MONTHLY_ACCOUNT_FEE;

        return CommonHelper::pmt($rate / 12, $nper, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms'])) + $fee;
    }

    private function getMaxCustomerRate()
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return $this->maximum_rate;
        } else {
            return ($this->input['asset_broker'] == 'Yes')
                ? $this->maximum_rate
                : $this->maximum_rate - 2;
        }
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
        $type = $this->getAssetType();

        return $this->getNAFBeforeFees() * (($this->getResidualAllowedPercentage($type, $this->actual_term)) / 100);
    }

    private function getActualTerm()
    {
        return $this->getAdjustedAcceptableAGETerm();
    }

    private function getSaleTypeKnockOutStatus()
    {
        if ($this->input['vendor_type'] === 'Dealer') {
            return 'Pass';
        }

        if ($this->input['vendor_type'] === 'Private Sale') {
            if ($this->input['sub_asset_type'] === 'Boat - Trailered' || $this->input['sub_asset_type'] === 'Boat - Moared') {
                return 'Pass';
            }
        }

        return 'Fail';
    }

    private function getTermKnockOutStatus()
    {
        if ($this->getActualTerm() >= 24) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getCreditHistoryKnockOutStatus()
    {
        if ($this->input['credit_history'] === 'Unpaid Infringements') {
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
            'Casual' => 6,
        ];

        return $this->getEmploymentRequirementsStatus($threshold[$this->input['employment_type']]);
    }

    private function getLoanSizeKnockOutStatus()
    {
        if ($this->getNAFBeforeFees() < 1500) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getAssetTypeKnockOutStatus()
    {
        // =IF(Inputs!C4="LeisureGoods",IF(OR(Inputs!C5="Caravan",Inputs!C5="Camper Trailer",Inputs!C5="Motorhome"),"Fail","Pass"),"Fail")
        if ($this->input['asset_type'] === 'Leisure Goods') {
            if ($this->input['sub_asset_type'] === 'Caravan' || $this->input['sub_asset_type'] === 'Camper Trailer' || $this->input['sub_asset_type'] === 'Motorhome') {
                return 'Fail';
            }

            return 'Pass';
        }

        return 'Fail';
    }

    private function getBankruptKnockOutStatus()
    {
        if ($this->input['previous_bankrupt'] == 'Yes') {
            return ($this->getDeposit() >= .50) ? 'Pass' : 'Fail';
        }

        return 'Pass';
    }

    private function getCustomerRate()
    {
        // =IF(Inputs!C3="Commercial Asset",H22,C38)
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return (float) $this->writing_rate;
        }

        return (float) $this->actual_rate;
    }

    private function getMaxAgeAtEOT()
    {
        return (in_array($this->input['sub_asset_type'], ['Jetski', 'Boat - Trailered', 'Boat - Moarded']))
                ? 30
                : 15;
    }

    private function isPropertyOwner()
    {
        return (in_array($this->input['residential_status'], ['Own Outright', 'Mortgage']) || $this->input['property_owner'] == 'Yes') ? 'Yes' : 'No';
    }

    private function getAdjustedAcceptableAGETerm()
    {
        $maxAgeAtEOT = $this->getMaxAgeAtEOT();
        $requestedAgeAtEOT = InputHelper::getRequestedAgeAtEOT($this->input);

        if ($requestedAgeAtEOT <= $maxAgeAtEOT) {
            $condition1 = $this->input['term_requested'];
        } else {
            $termYears = $this->input['term_requested'] / 12;
            $condition1 = ($termYears - ($requestedAgeAtEOT - $maxAgeAtEOT)) * 12;
        }

        $condition2 = 60;

        if ($this->naf >= 35000 && $this->isPropertyOwner() == 'Yes') {
            if (in_array($this->input['sub_asset_type'], ['Jetski', 'Boat - Trailered'])) {
                $condition2 = 84;
            }
        }

        $condition2 = 60;

        if ($this->naf >= 10000 && $this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            $condition2 = 84;
        }

        return min(max(0, $condition1), $condition2);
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

    private function getNAF()
    {
        return $this->input['amount_required'] +
                $this->getActualBrokerFee() +
                $this->getTotalActualFees();
    }

    private function getNAFBeforeFees()
    {
        return $this->input['amount_required'];
    }

    private function getMaximumBrokerFee()
    {
        return 990;
    }

    private function getActualBrokerFee()
    {
        $requested_broker_fee = (float) ($this->input['requested_broker_fee']);

        return min($requested_broker_fee, $this->getMaximumBrokerFee());
    }

    private function getLenderEstablishmentFee()
    {
        return self::ESTABLISHMENT_FEE;
    }

    private function getTotalActualFees()
    {
        return $this->getLenderEstablishmentFee() + self::PPSR;
    }

    private function getTable1Rate()
    {
        $asset_type = 'Table1';
        $vendor_type = $this->input['vendor_type'];

        if ($vendor_type !== 'Private Sale') {
            $vendor_type = 'Other';
        }
        $base_rate_row = DB::connection('quotes')->table('yamaha_finance_base_rates')->where('asset_type', $asset_type)->where('criteria', $this->criteria_rate)->where('vendor_type', $vendor_type)->first();

        if (! empty($base_rate_row)) {
            return $base_rate_row->rate;
        }
    }

    private function getTable2Rate()
    {
        $asset_type = 'Table2';
        $vendor_type = $this->input['vendor_type'];

        if ($vendor_type !== 'Private Sale') {
            $vendor_type = 'Other';
        }
        $base_rate_row = DB::connection('quotes')->table('yamaha_finance_base_rates')->where('asset_type', $asset_type)->where('criteria', $this->criteria_rate)->where('vendor_type', $vendor_type)->first();

        if (! empty($base_rate_row)) {
            return $base_rate_row->rate;
        }
    }

    private function getRateLoading()
    {
        /* if ($input['vehicle_condition'] === 'Used')
        {
           $variable = 'Used Asset Rate';
            $variable_object = QuoteLenderVariable::where('quote_lender_id', $this->model->id)->where('variable_name', $variable)->first();
            return $variable_object->value;


        } */

        return $this->getPrivateorUsed();
    }

    private function getCardedCommission($max = null)
    {
        if ($max) {
            return (5.0 / 100) * $this->naf;
        }

        return ($this->input['base_rate_per'] / 100) * $this->naf;
    }

    private function getCommissionMultiplier()
    {
        $rates = [0.4, 0.7, 0.8, 1, 1, 1];
        $months = [24, 36, 48, 60, 72, 84];

        $x = 0;
        $count = count($rates) - 1;

        while ($x <= $count) {
            if ($this->actual_term <= $months[$x]) {
                return $rates[$x];
            }

            $x++;
        }
    }

    private function getCommisionPercentage() // get Consumer Base Rate and Actual Rate
    {
        $input = $this->input;

        if ($input['loan_product'] == 'Consumer Asset') {
            // get carded rate
            $asset_type = 'Consumer Marine & Motorcycle';
            $amount = $this->getLoanSizeColumn();

            $card_base_rate = DB::connection('quotes')->table('ammf_base_rates')->where('asset_type', $asset_type)->where('criteria', $this->criteria_rate)->where('amount', $amount)->value('rate') ?: 0;

            $brate = $card_base_rate + $this->getRateLoading();
            $requested_rate = ($brate - (float) ($input['customer_discount_rate']));

            $i = 0;
            $per = 5.0;
            $x = ($brate - (float) ($input['customer_discount_rate']));
            $bper = 0;

            $stop = 0;

            while ($i <= 9) {
                if (round($requested_rate, 2) >= round($brate, 2) && $stop != 1) {
                    $ar = $brate; // actual rate
                    $bper = $per - (0.5 * $i);
                    $stop = 1;
                }

                $brate = $brate - 0.2;

                if ($stop != 1) {
                    $ar = $brate;
                }

                // percentage
                if ($i < 9) {
                    $x = $x - 0.1;
                }

                $i++;
            }

            $result['consumer_base_rate'] = $brate;
            $result['card_base_rate'] = $card_base_rate + $this->getRateLoading();
            $result['actual_rate'] = isset($ar) ? $ar : 0;
            $result['base_rate_per'] = $bper;

            $this->actual_rate = $result['actual_rate'];

            $input = array_merge($this->input, $result);
        }

        return $input;
    }

    private function getPrivateorUsed()
    {
        // =IF(OR(Inputs!C13="Private Sale",Inputs!C14="Used"),0.5%,0%)
        if ($this->input['vehicle_condition'] === 'Used' || $this->input['vehicle_condition'] === 'Private Sale') {
            return 0.5;
        }

        return 0;
    }

    private function getTableRate()
    {
        if (($this->input['sub_asset_type'] === 'Boat - Trailered' || $this->input['sub_asset_type'] === 'Boat - Moared') && $this->naf >= 35000) {
            $rate = $this->getTable1Rate();
        } else {
            $rate = $this->getTable2Rate();
        }

        return $rate;
    }

    private function getBaseRate()
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            $asset_type = 'Commercial Rate Plan';
            $criteria = 'New';
            $amount = ($this->naf < 35000) ? 'Base Rate <= $34,999 NAF' : 'Base Rate > $35,000 NAF';

            $card_base_rate = DB::connection('quotes')->table('ammf_base_rates')->where('asset_type', $asset_type)->where('criteria', $criteria)->where('amount', $amount)->value('rate') ?: 0;

            if ($this->input['vehicle_condition'] === 'Used') {
                return $card_base_rate + 1;
            }

            return $card_base_rate;
        } elseif ($this->input['loan_product'] == 'Consumer Asset') {
            return $this->input['consumer_base_rate'];
        } else {
            return 0;
        }
    }

    private function getWritingRate()
    {
        if ($this->requested_writing_rate > $this->maximum_rate) {
            return $this->maximum_rate;
        }

        if ($this->requested_writing_rate < $this->base_rate) {
            return $this->base_rate;
        }

        return $this->requested_writing_rate;
    }

    private function getMaximumRate()
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return (float) $this->base_rate + 7; // Add 7%
        }

        return (float) $this->input['card_base_rate'];
    }

    private function getRequestedRate()
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return (float) ($this->input['requested_writing_rate']);
        } else {
            return ($this->input['asset_broker'] == 'Yes')
                ? ($this->maximum_rate - (float) ($this->input['customer_discount_rate']))
                : $this->maximum_rate - 2;
        }
    }

    private function getSupportingDocs()
    {
        return ['Please check with lender.'];
    }

    private function getResidualAllowedPercentage($type, $term)
    {
        if ($this->getProductCanHaveBalloon() == 'Yes') {
            $result = $this->getAMMFAllowableResidualsTable()
                ->where('type', (string) $type)
                ->where('term', (string) $term)
                ->first();

            if ($result) {
                return $result->residual;
            }
        }
    }

    private function getAssetType()
    {
        if (strpos(strtolower($this->input['sub_asset_type']), 'bike') !== false) {
            return 'Bikes';
        } elseif ($this->input['vehicle_condition'] == 'New') {
            return 'Marine New';
        } else {
            return 'Marine Used';
        }
    }

    private function getProductCanHaveBalloon()
    {
        if ($this->criteria_rate === 'Standard' || $this->input['amount_required'] < 12000 || $this->actual_term > 60 ||
            $this->getTermColumn() == 99) {
            return 'No';
        } else {
            return 'Yes';
        }
    }

    private function getTermColumn()
    {
        switch ($this->actual_term) {
            case '24':
                return 3;

            case '36':
                return 4;

            case '48':
                return 5;

            case '60':
                return 6;

            default:
                return 99;
        }
    }

    private function getCalculationTable()
    {
        $variables = [];
        $baseRate = $this->getBaseRate();
        $oversRate = $this->getOversRate();
        $hiddenMaxVersion = $this->getHidden($this->maximum_rate) * 100;
        $naf = $this->getNaf();
        $residualAmount = $this->getResidualAmount();

        $variables['max_comms'] = ($hiddenMaxVersion * ($oversRate * 100)) * $this->applicable_commission_scale;

        $variables['requested'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] : 0;

        $variables['actual_requested'] = min($variables['max_comms'], $variables['requested']);

        $variables['requested_full_comm'] = ($variables['actual_requested'] / $oversRate / 100) * 100;

        $variables['base_total_payment'] = CommonHelper::pmt($baseRate / 12, $this->actual_term, $naf, $residualAmount, 0) * $this->actual_term;

        $variables['total_interest'] = $variables['base_total_payment'] - $naf;

        $variables['combined_total_naf'] = $naf + $variables['total_interest'] + $variables['requested_full_comm'];

        $variables['payment_of_above'] = $variables['combined_total_naf'] / $this->actual_term;

        $variables['rate_in_comms'] = CommonHelper::rate($this->actual_term, $variables['payment_of_above'], $naf, $residualAmount, 0) * 12;

        return $variables;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->total_actual_lender_fees;

        return CommonHelper::pmt($this->getActualCustomerRate() / 12, 60, -$pv, 0, 0) + self::MONTHLY_ACCOUNT_FEE;
    }
}
