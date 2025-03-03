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
        // $this->input['requested_writing_rate'] = 6.50;

        $output['name'] = $this->name;
        $output['logoClass'] = QuoteLender::where('name', $this->name)->first()->logo_class;
        $output['supportingDocs'] = $this->getSupportingDocs($this->input);

        $globalKnockOuts = InputHelper::getGlobalKnockOuts($this->input);
        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($globalKnockOuts) {
            $output['quotable'] = 'No';

            return $output;
        }

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            // dd($output);
            return $output;
        }

        $this->naf = $this->getNAF($this->input);
        $this->criteria_rate = $this->getCriteriaRate($this->input); // program
        $this->table_rate = $this->getTableRate($this->input);

        $input = $this->getCommisionPercentage($this->input);

        // $this->actual_rate = $input['actual_rate'];

        // $card_commission = $this->getCardedCommission($input);
        // $max_card_commission = $this->getCardedCommission($input, 'max');

        // Quotable?
        // dd($this->getKnockOuts($input), $input);
        $output['quotable'] = 'No';

        if (! in_array('Fail', $this->getKnockOuts($input))) {
            $output['quotable'] = 'Yes';
            $this->calculateVariables($input);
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

        // dd($request->route('guid'));
        //    dd($output);

        return $output;
    }

    public function getKnockOuts($input)
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus($input);
        $knockOuts['Credit History'] = $this->getCreditHistoryKnockOutStatus($input);
        $knockOuts['Employment'] = $this->getEmploymentKnockOutStatus($input);
        $knockOuts['Loan Size'] = $this->getLoanSizeKnockOutStatus(); // Min Loan Size $1500
        $knockOuts['Ex Bankrupt'] = $this->getBankruptKnockOutStatus();
        $knockOuts['Asset Type'] = $this->getAssetTypeKnockOutStatus($input);
        $knockOuts['Sale Type'] = $this->getSaleTypeKnockOutStatus($input);
        // $knockOuts['BMT'] = $this->getBMTKnockOutStatus($input);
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

        if ($this->naf > 50000) { // Loan amount under $50,000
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

    private function calculateVariables($input)  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->base_rate = $this->getBaseRate($input);
        $this->maximum_rate = $this->getMaximumRate($input);
        $this->requested_writing_rate = $this->getRequestedRate($input);
        $this->writing_rate = $this->getWritingRate($input);
        $this->actual_term = $this->getActualTerm($input);

        $this->customer_rate = $this->getCustomerRate($input);

        $this->actual_comm_ex_gst = $this->getActualCommissionExGST($input);

        $this->max_comm_ex_gst = $this->getMaxCommissionExGST($input);

        // dd($this->getActualCommissionExGST($input), $this->getMaxCommissionExGST($input));

        $this->residual_amount = $this->getResidualAmount($input);

        $this->applicable_commission_scale = $this->getApplicableCommissionScale();
        $this->actual_broker_fee = $this->getActualBrokerFee($input);
        $this->total_actual_lender_fees = $this->getTotalActualFees($input);
    }

    private function getActualCustomerRate()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return $this->customer_rate;
        }

        return (InputHelper::checkInputValue($this->input, 'requested_writing_rate'))
            ? $this->writing_rate : $this->getCalculationTable()['rate_in_comms'];
    }

    private function getActualCommissionExGST($input)
    {
        if ($input['loan_product'] == 'Consumer Asset') {
            return $this->getCardedCommission($input) * $this->getCommissionMultiplier($input);
        }

        return 0;
        // dd($this->getCardedCommission($input), $this->getCommissionMultiplier($input));
    }

    private function getMaxCommissionExGST($input)
    {
        return $this->getCardedCommission($input, 'max') * $this->getCommissionMultiplier($input);
    }

    private function getLoanSizeColumn($input)
    {
        if ($input['amount_required'] < 35000) {
            return 'Under $35,000';
        } elseif ($input['amount_required'] < 500000) {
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

        // var_dump($this->base_rate);
        // var_dump((CommonHelper::PMT($rate / 12, $commission_term_calc, $this->naf, $this->residual_amount) - $this->hidden_part2)*$this->actual_term);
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

        // dd($rate, $nper, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms']), $fee);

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

    private function getResidualAmount($input)
    {
        $residualAmount = min(
            (float) $input['balloon_requested'], (float) $this->getMaxAllowableResidual($input)
        );

        return $residualAmount;
    }

    private function getMaxAllowableResidual($input)
    {
        // if ($this->criteria_rate === 'Standard' || $input['amount_required'] < 12000)
        // {
        //     return 0;
        // }
        // return $input['amount_required'] * 0.4;
        $type = $this->getAssetType();

        // $term = $this->getTermColumn();
        return $this->getNAFBeforeFees($input) * (($this->getResidualAllowedPercentage($type, $this->actual_term, $input)) / 100);
    }

    private function getActualTerm($input)
    {
        return $this->getAdjustedAcceptableAGETerm($input);
    }

    private function getSaleTypeKnockOutStatus($input)
    {
        if ($input['vendor_type'] === 'Dealer') {
            return 'Pass';
        }

        if ($input['vendor_type'] === 'Private Sale') {
            if ($input['sub_asset_type'] === 'Boat - Trailered' || $input['sub_asset_type'] === 'Boat - Moared') {
                return 'Pass';
            }
        }

        return 'Fail';
    }

    private function getTermKnockOutStatus($input)
    {
        if ($this->getActualTerm($input) >= 24) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getCreditHistoryKnockOutStatus($input)
    {
        if ($input['credit_history'] === 'Unpaid Infringements') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getEmploymentKnockOutStatus($input)
    {
        if (
            $input['employment_type'] == '' ||
            $input['employment_type'] == 'Self Employed - Sole Trader' ||
            $input['employment_type'] == 'Self Employed - Company' ||
            ! InputHelper::checkInputValue($input, 'term_current_employment')
        ) {
            return 'Pass';
        }
        $threshold = [
            'Full Time' => 3,
            'Part Time' => 6,
            'Casual' => 6,
        ];

        return $this->getEmploymentRequirementsStatus($input, $threshold[$input['employment_type']]);
    }

    private function getLoanSizeKnockOutStatus()
    {
        if ($this->getNAFBeforeFees($this->input) < 1500) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getAssetTypeKnockOutStatus($input)
    {
        // =IF(Inputs!C4="LeisureGoods",IF(OR(Inputs!C5="Caravan",Inputs!C5="Camper Trailer",Inputs!C5="Motorhome"),"Fail","Pass"),"Fail")
        if ($input['asset_type'] === 'Leisure Goods') {
            if ($input['sub_asset_type'] === 'Caravan' || $input['sub_asset_type'] === 'Camper Trailer' || $input['sub_asset_type'] === 'Motorhome') {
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

    private function getCustomerRate($input)
    {
        // =IF(Inputs!C3="Commercial Asset",H22,C38)
        if ($input['loan_product'] == 'Commercial Asset') {
            return (float) $this->writing_rate;
        }

        return (float) $this->actual_rate;
    }

    private function getCriteriaRate($input)
    {
        if ($input['loan_product'] == 'Commercial Asset') {
            $input['credit_score_range'] = 0;
        }
        // comprehensive credit score range
        $arr = ['Unsure', '750 Plus', '600 - 749', '525 - 599', '0 - 524'];

        if (in_array($input['credit_score_range'], $arr)) {
            switch ($input['credit_score_range']) {
                case '750 Plus':
                    $input['credit_score_range'] = 750;

                    break;

                case '600 - 749':
                    $input['credit_score_range'] = 600;

                    break;

                case '525 - 599':
                    $input['credit_score_range'] = 525;

                    break;

                case '0 - 524':
                    $input['credit_score_range'] = 0;

                    break;

                default:
                    $input['credit_score_range'] = 0;

                    break;
            }
        }

        // dd($input['credit_score_range']);

        $criteria_sum = $this->getCriteriaSum($input);

        if ($input['credit_score_range'] < 1) {
            $consumer_program = 'Prime';
        } elseif ($input['credit_score_range'] < 400) {
            $consumer_program = 'Limited';
        } elseif ($input['credit_score_range'] < 600) {
            $consumer_program = 'Standard';
        } elseif ($input['credit_score_range'] < 800) {
            $consumer_program = 'Prime';
        } else {
            $consumer_program = 'Prime Plus';
        }

        // get final consumer program
        // =IF(AND(Q25="Limited",O68>=2),"Standard",IF(AND(Q25="Standard",O68>=3),"Prime",IF(AND(Q25="Prime",O68>=4),"Prime Plus",Q25)))

        if ($consumer_program == 'Limited' && $criteria_sum >= 2) {
            return 'Standard';
        } elseif ($consumer_program == 'Standard' && $criteria_sum >= 3) {
            return 'Prime';
        } elseif ($consumer_program == 'Prime' && $criteria_sum >= 4) {
            return 'Prime Plus';
        } else {
            return $consumer_program;
        }

        /* if ($criteria_sum >= 4)
         {
             return 'Prime Plus';
         }
         if ($criteria_sum === 3)
         {
             return 'Prime';
         }
         return 'Standard'; */
    }

    private function getCriteriaSum($input)
    {
        $criteria = $this->getCriteriaArray($input);
        $sum = 0;

        foreach ($criteria as $c) {
            if ($c === 1) {
                $sum++;
            }
        }

        return $sum;
    }

    private function getCriteriaArray($input)
    {
        $criteria = [];
        $criteria['deposit'] = $this->getDepositCriteria($input);
        $criteria['employment'] = $this->getEmpolymentCriteria($input);
        $criteria['years_residency'] = $this->getYearsResidency($input);
        $criteria['home_owner'] = $this->getHomeOwnerCriteria($input);
        // $criteria['credit_history'] = $this->getCreditHistoryCriteria($input);
        // $criteria['previous_ymf'] = $this->getPreviousYMFCriteria($input);

        return $criteria;
    }

    private function getYearsResidency($input)
    {
        if (! isset($input['term_current_residential'])) {
            $input['term_current_residential'] = 0;
        }

        if ($input['term_current_residential'] < 1 || $input['term_current_residential'] >= 36) {
            return 1;
        }

        return 0;
    }

    private function getDepositCriteria($input)
    {
        if (empty($input['deposit']) && empty($input['payout_amount']) && empty($input['trade_in_amount'])) {
            return 0;
        }
        $vehicle_purchase_price = (float) ($input['vehicle_purchase_price']);
        $deposit = (float) ($input['deposit']);
        $payout_amount = (float) ($input['payout_amount']);
        $trade_in_amount = (float) ($input['trade_in_amount']);

        if (($vehicle_purchase_price * 0.20) < ($deposit + $trade_in_amount - $payout_amount)) {
            return 1;
        } else {
            return 0;
        }
    }

    private function getHomeOwnerCriteria($input)
    {
        if (in_array($input['residential_status'], ['Mortgage', 'Own Outright']) || $input['property_owner'] == 'Yes') {
            return 1;
        }

        return 0;
    }

    private function getEmpolymentCriteria($input)
    {
        $continuityEmploymentTerm = $this->getContinuityEmploymentTerm($input);

        return ($continuityEmploymentTerm == 0 || $continuityEmploymentTerm > 36) ? 1 : 0;
    }

    private function getContinuityEmploymentTerm($input)
    {
        $termCurrentEmployment = $input['term_current_employment'] ?? 0;

        if ($termCurrentEmployment < 36) {
            if (isset($input['term_previous_employment']) && isset($input['gap_between_jobs'])) {
                $gap = ($input['gap_between_jobs'] < 5) ? $input['term_previous_employment'] : 0;

                return (int) $termCurrentEmployment + (int) $gap;
            }
        }

        return $termCurrentEmployment;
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

    private function getAdjustedAcceptableAGETerm($input)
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

    private function getEmploymentRequirementsStatus($input, int $threshold)
    {
        if ($input['term_current_employment'] < $threshold) {
            $term_entered = (int) ($input['term_current_employment'] +
                (($input['gap_between_jobs'] < 5) ? $input['term_previous_employment'] : 0));

            if ($term_entered > ($threshold - 1)) {
                return 'Pass';
            }

            return 'Fail';
        }

        return 'Pass';
    }

    private function getNAF($input)
    {
        // dd($this->input['amount_required'], $this->getActualBrokerFee($input), $this->getTotalActualFees($input));
        return $this->input['amount_required'] +
                $this->getActualBrokerFee($input) +
                $this->getTotalActualFees($input);
    }

    private function getNAFBeforeFees($input)
    {
        return $input['amount_required'];
    }

    private function getMaximumBrokerFee($input)
    {
        /* if ($input['sub_asset_type'] === 'Boat - Trailered')
         {
             return 990;
         }
         return 720; */

        // if ($input['amount_required'] < 35000) {
        // 	return 720;
        // }

        return 990;
    }

    private function getActualBrokerFee($input)
    {
        $requested_broker_fee = (float) ($input['requested_broker_fee']);

        return min($requested_broker_fee, $this->getMaximumBrokerFee($input));
    }

    private function getLenderEstablishmentFee($input)
    {
        return self::ESTABLISHMENT_FEE;
    }

    private function getTotalActualFees($input)
    {
        return $this->getLenderEstablishmentFee($input) + self::PPSR;
    }

    private function getTable1Rate($input)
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

    private function getTable2Rate($input)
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

    private function getRateLoading($input)
    {
        /* if ($input['vehicle_condition'] === 'Used')
        {
           $variable = 'Used Asset Rate';
            $variable_object = QuoteLenderVariable::where('quote_lender_id', $this->model->id)->where('variable_name', $variable)->first();
            return $variable_object->value;


        } */

        return $this->getPrivateorUserd($input);
    }

    private function getCardedCommission($input, $max = null)
    {
        if ($max) {
            return (5.0 / 100) * $this->naf;
        }

        // dd($input['amount_required'], $this->naf, $input['base_rate_per']);
        // dd($input['base_rate_per'] / 100 , $this->naf);
        return ($input['base_rate_per'] / 100) * $this->naf;
    }

    private function getCommissionMultiplier($input)
    {
        $rates = [0.4, 0.7, 0.8, 1, 1, 1];
        $months = [24, 36, 48, 60, 72, 84];

        $x = 0;
        $count = count($rates) - 1;

        while ($x <= $count) {
            // echo "<pre>";
            // echo $this->actual_term .' <= '. $months[$x];
            // echo "</pre>";
            if ($this->actual_term <= $months[$x]) {
                return $rates[$x];
            }

            $x++;
        }
    }

    private function getCommisionPercentage($input) // get Consumer Base Rate and Actual Rate
    {
        if ($input['loan_product'] == 'Consumer Asset') {
            // get carded rate
            $asset_type = 'Consumer Marine & Motorcycle';
            $criteria = $this->criteria_rate;
            $amount = $this->getLoanSizeColumn($input);

            $card_base_rate = DB::connection('quotes')->table('ammf_base_rates')->where('asset_type', $asset_type)->where('criteria', $this->criteria_rate)->where('amount', $amount)->first()->rate;

            // $card_base_rate = 7.79;

            $brate = $card_base_rate + $this->getRateLoading($input);
            $requested_rate = ($brate - (float) ($input['customer_discount_rate']));

            $i = 0;
            $per = 5.0;
            $x = ($brate - (float) ($input['customer_discount_rate']));
            $bper = 0;

            $stop = 0;

            while ($i <= 9) {
                if (round($requested_rate, 2) >= round($brate, 2) && $stop != 1) {
                    $ar = $brate; // actual rate
                    // $bper = $per; //base rate percentage
                    $bper = $per - (0.5 * $i);
                    $stop = 1;
                }

                $brate = $brate - 0.2;

                if ($stop != 1) {
                    $ar = $brate;
                }

                // percentage

                if ($i < 9) {
                    $per1 = $per * $x;

                    // echo '<pre>';
                    // echo $x . '=> '. $per1 .'=>'. $i;
                    // echo '</pre>';

                    $x = $x - 0.1;
                }

                $i++;
            }

            $result['consumer_base_rate'] = $brate;
            $result['card_base_rate'] = isset($card_base_rate) ? $card_base_rate + $this->getRateLoading($input) : 0;
            $result['actual_rate'] = isset($ar) ? $ar : 0;
            $result['base_rate_per'] = $bper;

            $this->actual_rate = $result['actual_rate'];

            $input = array_merge($input, $result);
        }

        return $input;
    }

    private function getPrivateorUserd($input)
    {
        // =IF(OR(Inputs!C13="Private Sale",Inputs!C14="Used"),0.5%,0%)
        if ($input['vehicle_condition'] === 'Used' || $input['vehicle_condition'] === 'Private Sale') {
            return 0.5;
        }

        return 0;
    }

    private function getTableRate($input)
    {
        if (($input['sub_asset_type'] === 'Boat - Trailered' || $input['sub_asset_type'] === 'Boat - Moared') && $this->naf >= 35000) {
            $rate = $this->getTable1Rate($input);
        } else {
            $rate = $this->getTable2Rate($input);
        }

        return $rate;
    }

    private function getBaseRate($input)
    {
        if ($input['loan_product'] == 'Commercial Asset') {
            $asset_type = 'Commercial Rate Plan';
            $criteria = 'New';
            $amount = ($this->naf < 35000) ? 'Base Rate <= $34,999 NAF' : 'Base Rate > $35,000 NAF';

            $card_base_rate = DB::connection('quotes')->table('ammf_base_rates')->where('asset_type', $asset_type)->where('criteria', $criteria)->where('amount', $amount)->first()->rate;

            if ($input['vehicle_condition'] === 'Used') {
                return $card_base_rate + 1;
            }

            return $card_base_rate;
        } elseif ($input['loan_product'] == 'Consumer Asset') {
            return $input['consumer_base_rate'];
        } else {
            return 0;
        }

        // return $this->table_rate + $this->getRateLoading($input);
    }

    private function getWritingRate($input)
    {
        if ($this->requested_writing_rate > $this->maximum_rate) {
            return $this->maximum_rate;
        }

        if ($this->requested_writing_rate < $this->base_rate) {
            return $this->base_rate;
        }

        return $this->requested_writing_rate;
    }

    private function getMaximumRate($input)
    {
        if ($input['loan_product'] == 'Commercial Asset') {
            return (float) $this->base_rate + 7; // Add 7%
        }

        return (float) $input['card_base_rate'];
    }

    private function getRequestedRate($input)
    {
        if ($input['loan_product'] == 'Commercial Asset') {
            return (float) ($input['requested_writing_rate']);
        } else {
            return ($this->input['asset_broker'] == 'Yes')
                ? ($this->maximum_rate - (float) ($input['customer_discount_rate']))
                : $this->maximum_rate - 2;
        }
    }

    private function getSupportingDocs($input)
    {
        return ['Please check with lender.'];
    }

    private function getResidualAllowedPercentage($type, $term, $input)
    {
        if ($this->getProductCanHaveBalloon($input) == 'Yes') {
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

    private function getProductCanHaveBalloon($input)
    {
        if ($this->criteria_rate === 'Standard' || $input['amount_required'] < 12000 || $this->actual_term > 60 ||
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
        $baseRate = $this->getBaseRate($this->input);
        $oversRate = $this->getOversRate();
        $hiddenMaxVersion = $this->getHidden($this->maximum_rate) * 100;
        $naf = $this->getNaf($this->input);
        $residualAmount = $this->getResidualAmount($this->input);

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
