<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ANZEdge
{
    /**
     * INPUTS SHEET CONSTANTS
     */
    const COMMERCIAL_LENDER_FEE = 375; // currency - $

    const CONSUMER_LENDER_FEE = 350; // currency - $

    const MAX_AGE_AT_EOT = 12; // Years

    const MAX_BROKER_FEE = 990; // currency - $

    const MONTHLY_ACCOUNT_FEE = 0; // currency - $

    const OVERS_RATE = 100;

    const PPSR = 6;

    const NEGATIVE_EQUITY = 0.2;

    protected $model;

    protected $name = 'ANZ Edge';

    protected $naf;

    protected $base_rate;

    protected $maximum_rate;

    protected $writing_rate;

    protected $actual_term;

    protected $residual_amount;

    protected $actual_broker_fee;

    protected $commission_term;

    protected $total_actual_lender_fees;

    protected $retail_value;

    public function __construct(protected $input)
    {
        $this->input = $input;
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->model = QuoteLender::where('name', $this->name)->first();

        if (! Cache::has('ANZEdgeBaseRatesTable')) {
            Cache::put(
                'ANZEdgeBaseRatesTable',
                DB::connection('quotes')->table('anz_edge_base_rates')->get(),
                120
            );
        }

        if (! Cache::has('ANZEdgeAllowableResidualsTable')) {
            Cache::put(
                'ANZEdgeAllowableResidualsTable',
                DB::connection('quotes')->table('anz_edge_allowable_residuals')->get(),
                120
            );
        }

        if (! Cache::has('ANZEdgeQuoteLenderVariableTable')) {
            Cache::put(
                'ANZEdgeQuoteLenderVariableTable',
                DB::connection('quotes')->table('quote_lender_variables')->where('quote_lender_id', $this->model->id)->get(),
                120
            );
        }
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getAnzEdgeBaseRatesTable()
    {
        return collect(Cache::get('ANZEdgeBaseRatesTable', function () {
            DB::connection('quotes')->table('anz_edge_base_rates')->get();
        }));
    }

    public function getAnzEdgeAllowableResidualsTable()
    {
        return collect(Cache::get('ANZEdgeAllowableResidualsTable', function () {
            DB::connection('quotes')->table('anz_edge_allowable_residuals')->get();
        }));
    }

    public function getOutput()
    {
        $input = $this->input; // TODO: refactor - remove the need for this.

        $output['name'] = $this->name;
        $output['logoClass'] = 'lender-logo-anz';
        $output['supportingDocs'] = $this->getSupportingDocs($input);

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
        $this->actual_term = $this->getActualTerm();
        $this->actual_broker_fee = $this->getActualBrokerFee($input);
        $this->total_actual_lender_fees = $this->getTotalActualFees($input);
        $this->naf = $this->getNAF();

        // Quotable?
        $output['quotable'] = 'No';

        // dd($this->getKnockOuts($input));
        if (! in_array('Fail', $this->getKnockOuts($input))) {
            $output['quotable'] = 'Yes';
            $this->calculateVariables($input);
        } else {
            return $output;
        }

        // Actual Payment
        $output['actual_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->getCustomerRate(),
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment('actual'),
            'Commission Inc GST' => $this->getCommissionIncGST('actual'),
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
            'Monthly Payment' => $this->getMonthlyPayment('base'),
            'Commission Inc GST' => $this->getCommissionIncGST('base'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        // Max Rate Payment
        $output['max_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->maximum_rate,
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment('maximum'),
            'Commission Inc GST' => $this->getCommissionIncGST('maximum'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        $output['variables'] = [
            'ppsr' => self::PPSR,
            'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
            'setup_risk_fee' => $this->total_actual_lender_fees - self::PPSR,
        ];

        // dd($output);
        return $output;
    }

    public function getKnockOuts($input)
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus($input);
        $knockOuts['Credit History'] = $this->getCreditHistoryKnockOutStatus($input);
        $knockOuts['Employment'] = $this->getEmploymentKnockOutStatus($input);
        $knockOuts['LTV'] = $this->getLTVKnockOutStatus($input);
        $knockOuts['Asset Type'] = $this->getAssetTypeKnockOutStatus($input);
        $knockOuts['Product Type'] = $this->getLoanProductTypeKnockOutStatus($input);
        $knockOuts['Low Doc Leisure'] = $this->getLowDocLeisureKnockOutStatus($input);
        $knockOuts['Lite Doc'] = $this->getLiteDocKnockOutStatus();
        $knockOuts['Self Dec'] = $this->getSelfDecKnockOutStatus();

        return $knockOuts;
    }

    public function getLiteDocKnockOutStatus(): string
    {
        return $this->streamlineCheck() ? 'Pass' : 'Fail';
    }

    public function streamlineCheck(): bool
    {
        return collect([
            'Max NAF $150K' => ($this->naf <= 150000),
            'Must be a Property owner?' => $this->isPropertyOwner(),
            'Dealer, Private, or sale and buy back only' => $this->validVendorType(),
            'Motor Vehicles and Motor Bikes (Road Reg) only' => $this->validAssetType(),
            'GST must be over 12 months' => $this->input['gst_registered_term'] >= 1,
            'Neg Equity must be below 20%' => $this->validNegativeEquity(),
        ])->every(fn ($check) => $check);
    }

    public function isPropertyOwner(): bool
    {
        return in_array($this->input['residential_status'], ['Own Outright', 'Mortgage'])
            || $this->input['property_owner'] === 'Yes';
    }

    public function validVendorType(): bool
    {
        return in_array($this->input['vendor_type'], ['Dealer', 'Private Sale', 'Sale & Buy Back']);
    }

    public function validAssetType(): bool
    {
        return $this->input['asset_type'] === 'Motor Vehicle'
            || $this->input['sub_asset_type'] === 'Motorbike - Road Registered';
    }

    public function validNegativeEquity(): bool
    {
        return $this->input['vendor_type'] !== 'Dealer'
            || $this->input['payout_amount'] <= 0
            || $this->checkEquity();
    }

    public function checkEquity(): bool
    {
        return (($this->input['payout_amount'] - $this->input['trade_in_amount'] - $this->input['deposit']) / $this->input['vehicle_purchase_price']) <= self::NEGATIVE_EQUITY;
    }

    private function calculateVariables($input)  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->base_rate = $this->getBaseRate();
        $this->residual_amount = $this->getResidualAmount($input);
        $this->maximum_rate = $this->getMaximumRate();
        $this->writing_rate = $this->getWritingRate();
        $this->commission_term = $this->getCommissionTermCalc($input);
    }

    private function getRetailValue()
    {
        return $this->input['retail_value'] ?: 0;
    }

    private function getCommissionIncGST($type)
    {
        switch ($type) {
            case 'actual':

                if (! InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                    return $this->getAsPercentageA()['actual'];
                }

                $key = array_search($this->writing_rate, $this->getBrokerageLoading()['max_rate_to_customer']);

                return $this->getBrokerageLoading()['max_earn_inc_gst'][$key];

            case 'base':
                return $this->getBrokerageLoading()['max_earn_inc_gst'][0];

            case 'maximum':
                return array_reverse($this->getBrokerageLoading()['max_earn_inc_gst'])[0];

            default:
                return 0;
        }
    }

    private function getMonthlyPayment($payment)
    {
        switch ($payment) {
            case 'actual':

                if (! InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                    return $this->getAsPercentageB()['payment'];
                }

                $key = array_search($this->writing_rate, $this->getBrokerageLoading()['max_rate_to_customer']);

                return $this->getBrokerageLoading()['max_earn_payment'][$key];

            case 'base':
                return $this->getBrokerageLoading()['max_earn_payment'][0];

            case 'maximum':
                return array_reverse($this->getBrokerageLoading()['max_earn_payment'])[0];

            default:
                return 0;
        }
    }

    private function getResidualAmount($input)
    {
        $max_allowed = $this->getMaxAllowableResidual();

        if ($max_allowed == null) {
            return null;
        }
        $residualAmount = min(
            (float) $input['balloon_requested'],
            (float) $max_allowed
        );

        return $residualAmount;
    }

    private function getMaxAllowableResidual()
    {
        if (isset($this->input['dealer_retail'])) {
            if ($this->input['dealer_retail'] > 1) {
                return $this->input['dealer_retail'] * $this->getResidualAllowedPercentage($this->input);
            }
        }

        return $this->input['amount_required'] * $this->getResidualAllowedPercentage($this->input);
    }

    private function getResidualAllowedPercentage($input)
    {
        // Get Term
        $term = $this->actual_term;

        if ($term > 60) {
            $term = '>60';
        }

        // Get Age
        $age = null;

        if (InputHelper::getVehicleAge($input) <= 3) {
            $age = 'New to <= 3 years';
        } elseif (InputHelper::getVehicleAge($input) <= 7) {
            $age = '> 3 years to <= 7 years';
        }

        // Get result
        $query = $this->getAnzEdgeAllowableResidualsTable();

        if ($age) {
            $query->where('age', (string) $age);
        }

        $result = $query->where('term', (string) $term)
            ->first();

        return ! empty($result) ? $result->residual : 0;
    }

    private function getActualTerm()
    {
        $input = $this->input;

        if ($input['loan_product'] == 'Consumer Asset') {
            return $this->getAdjustedAcceptableConsumerTerm();
        }

        if ($input['loan_product'] == 'Commercial Asset') {
            return $this->getAdjustedAcceptableCommercialTerm($input);
        }
    }

    private function getLowDocLeisureKnockOutStatus($input)
    {
        if ($this->input['employment_type'] == 'Leisure Goods' && $this->isLiteDoc()) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getSelfDecKnockOutStatus()
    {
        return ($this->input['business_income_verification_method'] == 'Self Declaration') ? 'Fail' : 'Pass';
    }

    private function isLiteDoc()
    {
        return $this->input['business_income_verification_method'] == 'Lite Documentation';
    }

    private function getTermKnockOutStatus($input)
    {
        if ($this->getAdjustedAcceptableConsumerTerm()) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getCreditHistoryKnockOutStatus($input)
    {
        return ($input['previous_bankrupt'] == 'Yes' || $input['credit_history'] == 'Unpaid Infringements') ? 'Fail' : 'Pass';
    }

    private function getEmploymentKnockOutStatus($input)
    {
        if (
            $input['employment_type'] == '' ||
            $input['employment_type'] == 'Self Employed - Sole Trader' ||
            $input['employment_type'] == 'Self Employed - Company' ||
            $input['term_current_employment'] == 0
        ) {
            return 'Pass';
        }
        $threshold = [
            'Full Time' => 3,
            'Part Time' => 6,
            'Casual' => 12,
        ];

        return $this->getEmploymentRequirementsStatus($input, $threshold[$input['employment_type']] ?? null);
    }

    private function getLTVKnockOutStatus($input)
    {
        // Updated logic 20170419
        if ($input['asset_type'] != 'Motor Vehicle') {
            return 'Fail';
        }

        if ($this->retail_value == 0 && $input['trade_value'] == 0 && $input['dealer_retail'] == 0) {
            return 'Pass';
        }

        if (($this->getMaxAllowableLTV($input) + 1) <= $this->getLTVApplicable($input)) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getAssetTypeKnockOutStatus($input)
    {
        if ($input['asset_type'] == 'Motor Vehicle') {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getLoanProductTypeKnockOutStatus($input)
    {
        if ($input['loan_product'] == 'Commercial Asset') {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getAdjustedAcceptableConsumerTerm()
    {
        $items[] = 60;
        $requested_age_at_eot = InputHelper::getRequestedAgeAtEOT($this->input);

        if ($requested_age_at_eot < 12) {
            $partA = $this->input['term_requested'];
        } else {
            $partA = (
                InputHelper::getTermYears($this->input) -
                ($requested_age_at_eot - self::MAX_AGE_AT_EOT)
            ) * 12;
        }
        $items[] = max(0, $partA);

        return min($items);
    }

    private function getAdjustedAcceptableCommercialTerm($input)
    {
        $toCompare[] = 0;
        $requested_age_at_eot = InputHelper::getRequestedAgeAtEOT($this->input);

        if ($requested_age_at_eot < 12) {
            $term = $this->input['term_requested'];
        } else {
            $term = (
                InputHelper::getTermYears($this->input) -
                ($requested_age_at_eot - self::MAX_AGE_AT_EOT)
            ) * 12;
        }

        if ($term > 60) {
            $toCompare[] = 60;
        } else {
            $toCompare[] = $term;
        }

        return max($toCompare);
    }

    private function getEmploymentRequirementsStatus($input, ?int $threshold)
    {
        $threshold ??= 0;

        if ($input['term_current_employment'] < $threshold) {
            $term_entered = (int) $input['term_current_employment'] +
                (($input['gap_between_jobs'] < 5) ? (int) $input['term_previous_employment'] : 0);

            if ((int) $term_entered > ($threshold - 1)) {
                return 'Pass';
            }

            return 'Fail';
        }

        return 'Pass';
    }

    private function getMaxAllowableLTV($input)
    {
        // Updated logic 20170406
        if ($input['loan_product'] == 'Commercial Asset') {
            return 180;
        } elseif ($input['vehicle_condition'] == 'New') {
            return 140;
        } elseif ($input['residential_status'] == 'Mortgage' || $input['property_owner'] == 'Yes') {
            return 140;
        } elseif ($input['residential_status'] == 'Own Outright') {
            return 140;
        } else {
            return 125;
        }
    }

    private function getLTVApplicable($input)
    {
        if ($input['vehicle_condition'] == 'New') {
            return $this->getLTVNew($input);
        }

        if ($input['vehicle_condition'] == 'Used') {
            return $this->getLTVUsed($input);
        }

        exit('Error Ref: ANZ 3cc577581ad79a6ce69fea8167ccb55c');
    }

    private function getLTVNew($input)
    {
        if ($input['dealer_retail'] == 0 || $input['retail_value'] == 0) {
            return 0;
        }

        if (blank($input['dealer_retail']) || blank($input['retail_value'])) {
            return 0;
        }

        return ($this->naf / $this->retail_value) * 100;
    }

    private function getLTVUsed($input)
    {
        if ($input['trade_value'] == 0) {
            return 0;
        }
        $resultAsDecimal = $this->naf / $input['trade_value'];

        return $resultAsDecimal * 100; // return as percentage
    }

    private function getNAF()
    {
        $input = $this->input;

        return $this->input['amount_required'] +
            $this->actual_broker_fee +
            $this->total_actual_lender_fees;
    }

    private function getActualBrokerFee($input)
    {
        $maximum_broker_fee = 0;

        if ($input['requested_broker_fee'] > $maximum_broker_fee) {
            return $maximum_broker_fee;
        }

        return $input['requested_broker_fee'] ?? 0;
    }

    private function getTotalActualFees($input)
    {
        if ($input['loan_product'] == 'Consumer Asset') {
            return self::CONSUMER_LENDER_FEE + self::PPSR;
        }

        if ($input['loan_product'] == 'Commercial Asset') {
            return self::COMMERCIAL_LENDER_FEE + self::PPSR;
        }
    }

    private function getWritingRate()
    {
        $baseRate = $this->getBaseRate();
        $brokerageLoadings = $this->getBrokerageLoading();
        $brokerageLoadings['max_rate_to_customer'][0] = $baseRate;
        $maxRateToCustomer = array_reverse($brokerageLoadings['max_rate_to_customer']);

        foreach ($maxRateToCustomer as $rate) {
            if ($this->input['requested_writing_rate'] >= $rate) {
                return $rate;
            }
        }

        return $baseRate;
    }

    private function getCommissionTermCalc($input)
    {
        if ($this->actual_term > 60) {
            return 60;
        }

        return $this->actual_term;
    }

    private function getMaximumRate()
    {
        return array_reverse($this->getBrokerageLoading()['max_rate_to_customer'])[0];
    }

    private function getRateLoadings()
    {
        $rate_on_term = 0;

        if ($this->actual_term > 60.1) {
            $rate_on_term = 0.6;
        }

        // adverseCredit
        $adverseCredit = 0;

        if (
            $this->input['loan_product'] == 'Consumer Asset' &&
            $this->input['credit_history'] == 'Paid Infringements'
        ) {
            $adverseCredit = 0.4;
        }

        return $rate_on_term + $adverseCredit;
    }

    private function getSupportingDocs($input)
    {
        if ($input['loan_product'] == 'Commercial Asset') {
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

    private function getPaymentTerms()
    {
        return $this->input['payment_terms'] == 'In Arrears' ? 0 : 1;
    }

    private function getRateRow()
    {
        if (InputHelper::getVehicleAge($this->input) > 1) {
            return 'Property Owner';
        }

        return 'All';
    }

    private function getRateColumn()
    {
        if ((($this->input['dealer_retail'] ?? 0) + ($this->input['retail_value'] ?? 0) + (($this->input['trade_value'] ?? 0)) == 0) || ($this->getLTVApplicable($this->input) < 141)) {
            return '< 140%';
        } elseif ($this->getLTVApplicable($this->input) < 181) {
            return '> 140%';
        }

        return 'N/A';
    }

    private function getBaseRate()
    {
        $result = DB::connection('quotes')->table('anz_edge_base_rates')
            ->where('type', $this->getRateRow())
            ->where('ltv_condition', $this->getRateColumn())
            ->first();

        if (! empty($result)) {
            return $result->base_rate + $this->getRateLoadings();
        }

        return 0;
    }

    private function getRates()
    {
        $rate = [
            0.0,
        ];

        for ($i = 0; $i < 8; $i++) {
            if ($i == 7) {
                $rate[] = (last($rate) + .35);
            } else {
                $rate[] = (last($rate) + .5);
            }
        }

        return $rate;
    }

    private function getBrokerageLoading()
    {
        $brokerageLoading = [];

        for ($i = 0; $i < count($this->getRates()); $i++) {
            $brokerageLoading['max_earn_inc_gst'][$i] = $this->getNaf() * ($this->getRates()[$i] / 100);
            $brokerageLoading['max_earn_naf'][$i] = $this->getNaf() + ($brokerageLoading['max_earn_inc_gst'][$i] - ($brokerageLoading['max_earn_inc_gst'][$i] / 11 * $this->getMaxEarnNafRate()[$i]));
            $brokerageLoading['max_earn_payment'][$i] = CommonHelper::pmt($this->getBaseRate() / 12, $this->getActualTerm(), $brokerageLoading['max_earn_naf'][$i], $this->residual_amount, $this->getPaymentTerms());
            $brokerageLoading['max_rate_to_customer'][$i] = round(CommonHelper::rate($this->getActualTerm(), $brokerageLoading['max_earn_payment'][$i], $brokerageLoading['max_earn_naf'][0], $this->residual_amount, $this->getPaymentTerms()) * 12, 2);
        }

        return $brokerageLoading;
    }

    private function getMaxEarnNafRate()
    {
        return [
            .64,
            .96,
            .91,
            .865,
            .815,
            .765,
            .72,
            .671,
            .638,
        ];
    }

    private function getAsPercentageA()
    {
        $variables = [];

        $variables['max_brokerage_naf_gst'] = (3.5 * $this->naf) / 100;
        $variables['requested'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] : 0;

        $variables['actual'] = min($variables['max_brokerage_naf_gst'], $variables['requested']) * 1.1;

        $variables['actual_naf'] = ($variables['actual'] / $this->naf) * 100;

        $variables['brokerage_discount'] = $this->getBrokerageDiscount($variables['actual_naf']);

        return $variables;
    }

    private function getBrokerageDiscount($actualNaf)
    {
        if ($actualNaf <= 0.5) {
            return .96;
        } elseif ($actualNaf <= 1) {
            return .91;
        } elseif ($actualNaf <= 1.5) {
            return .865;
        } elseif ($actualNaf <= 2) {
            return .815;
        } elseif ($actualNaf <= 2.5) {
            return .765;
        } elseif ($actualNaf <= 3) {
            return .72;
        } elseif ($actualNaf < 3.5) {
            return .671;
        }

        return .638;
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $baseRate = $this->getBaseRate();
        $percentageA = $this->getAsPercentageA();
        $paymentTerms = $this->getPaymentTerms();

        $variables['lender_rate'] = $baseRate;

        $variables['naf_inc_brokerage'] = $this->naf + ($percentageA['actual'] - ($percentageA['actual'] / 11 * $percentageA['brokerage_discount']));

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $this->actual_term, $variables['naf_inc_brokerage'], $this->residual_amount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($this->actual_term, $variables['payment'], $this->naf, $this->residual_amount, $paymentTerms) * 12;

        return $variables;
    }

    private function getCustomerRate()
    {
        if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
            return $this->writing_rate;
        }

        return $this->getAsPercentageB()['customer_rate'];
    }
}
