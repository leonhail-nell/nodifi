<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Westpac
{
    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 0;

    const MAX_ALLOWABLE_LTV = 130;

    public static $private_sale_fee = 0;

    public static $maximum_broker_fee = 0;

    public static $lender_fee = 500;

    protected $model;

    protected $name = 'Westpac';

    protected $naf;

    protected $base_rate;

    protected $vehicle_age;

    protected $maximum_rate;

    protected $writing_rate;

    protected $actual_term;

    protected $residual_amount;

    protected $actual_broker_fee;

    protected $total_actual_lender_fees;

    protected $applicable_xpress_category;

    protected $R58;

    protected $R59;

    protected $U38;

    protected $applicable_full_doc_rate_chat;

    protected $earn_rates;

    protected $earn_rate_index;

    protected $payment_terms;

    public function __construct(protected $input)
    {
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->model = QuoteLender::where('name', $this->name)->first();

        if (! Cache::has('WestpacBaseRatesTable')) {
            Cache::put(
                'WestpacBaseRatesTable', DB::connection('quotes')->table('westpac_base_rates')->get(), 120
            );
        }

        if (! Cache::has('WestpacResidualsAmountTable')) {
            Cache::put(
                'WestpacResidualsAmountTable', DB::connection('quotes')->table('westpac_residuals_amount')->get(), 120
            );
        }
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getWestpacBaseRatesTable()
    {
        return collect(Cache::get('WestpacBaseRatesTable', function () {
            DB::connection('quotes')->table('westpac_base_rates')->get();
        }));
    }

    public function getWestpacResidualsAmountTable()
    {
        return collect(Cache::get('WestpacResidualsAmountTable', function () {
            DB::connection('quotes')->table('westpac_residuals_amount')->get();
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

        $this->payment_terms = $this->getPaymentTerms();
        $this->vehicle_age = InputHelper::getVehicleAge($this->input);
        $this->actual_term = $this->getActualTerm();
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->total_actual_lender_fees = $this->getTotalActualFees();
        $this->naf = $this->getNAF();
        $this->applicable_xpress_category = $this->getApplicableXpressCategory();
        $this->applicable_full_doc_rate_chat = $this->getApplicableFullDocRateChart();
        $this->residual_amount = $this->getResidualAmount();

        // Quotable?
        $output['quotable'] = 'No';

        /**
         * Uncomment below 2 lines of code if we encountered again the issue about Westpac not being quoted when the asset_type is Heavy Vehicle or Other Equipment
         *
         * by: vianca
         */
        // $exclude_knockout = $this->isNotQuoted(["Heavy Vehicles","Other Equipment"]);
        // $knockouts = ($exclude_knockout) ? ['Fail'] : $this->getKnockOuts();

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
            'Customer Rate' => (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) ? $this->writing_rate : $this->getAsPercentageB()['customer_rate'],
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->writing_rate, 'actual'),
            'Commission Inc GST' => $this->getCommissionIncGst($this->earn_rate_index, 'actual'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            'Risk Fee' => 0,
            'PPSR Fee' => 0,
        ];

        // Base Rate Payment
        $output['base_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->base_rate,
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->base_rate, 'base'),
            'Commission Inc GST' => $this->getCommissionIncGst(0, 'base'),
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
            'Monthly Payment' => $this->getMonthlyPayment($this->maximum_rate, 'max'),
            'Commission Inc GST' => $this->getCommissionIncGst(count($this->getBrokerageLoadingRates()) - 1, 'max'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => self::$maximum_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        $output['variables'] = [
            'ppsr' => self::PPSR,
            'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
            'setup_risk_fee' => $this->total_actual_lender_fees - self::PPSR,
        ];

        // dd($knockouts, $output);
        return $output;
    }

    public function getKnockOuts()
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus();
        $knockOuts['Loan Usage'] = $this->getLoanUsageKnockOutStatus();
        $knockOuts['Loan Minimum'] = $this->getLoanMinimumKnockOutStatus();
        $knockOuts['Asset'] = $this->getAssetKnockOutStatus();
        $knockOuts['Leisure Goods'] = $this->getLeisureGoodsKnockOutStatus();
        $knockOuts['Streamline'] = $this->getStreamlineKnockOutStatus();
        $knockOuts['Low Doc Loans'] = $this->getLowDocLoans();
        $knockOuts['Bankrupt'] = $this->getBankrupt();
        $knockOuts['Infringements'] = $this->getInfringements();
        $knockOuts['LTV'] = $this->getLTVKnockoutStatus();
        $knockOuts['Full Doc ABN'] = $this->getFullDocAbnStatus();

        return $knockOuts;
    }

    private function calculateVariables()  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->base_rate = $this->getBaseRate();
        $this->earn_rates = $this->getEarnRates();
        $this->maximum_rate = $this->getMaximumRate();
        $this->writing_rate = $this->getWritingRate();
        $this->residual_amount = $this->getResidualAmount();
    }

    private function getMonthlyPayment($rate, $type)
    {
        if ($type == 'actual' && ! InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
            return $this->getAsPercentageB()['payment'];
        }

        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = ($this->residual_amount) ? $this->residual_amount : 0;
        $fee = self::MONTHLY_ACCOUNT_FEE;

        return CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->payment_terms) + $fee;
    }

    private function isSelfDec()
    {
        if (in_array($this->input['business_income_verification_method'], ['Self Declaration', 'Lite Documentation'])) {
            return 'Yes';
        }

        return 'No';
    }

    private function getPaymentTerms()
    {
        return CommonHelper::getPaymentTermsType($this->input['payment_terms']);
    }

    private function getResidualAmount()
    {
        $category = '';

        switch (true) {
            case $this->input['asset_type'] === 'Motor Vehicle':
                $category = 'Motor Vehicles';

                break;

            case $this->input['sub_asset_type'] === 'Trailer (truck)':
                $category = 'Trailers';

                break;

            case in_array($this->input['asset_type'], [
                'Yellow Goods',
                'Agricultural Machinery',
                'Heavy Vehicles',
            ]) || $this->input['sub_asset_type'] === 'Material Handling - Fork Lifts, Scissor Lifts, etc':
                $category = 'Commercial';

                break;

            default:
                $category = 'Other';

                break;
        }

        $term_array = [12, 24, 36, 48, 60];

        if (! in_array($this->actual_term, $term_array)) {
            $term = '>60';
        } else {
            $term = (string) $this->actual_term;
        }

        $residual_row = $this->getWestpacResidualsAmountTable()->where('category', $category)
            ->where('term', $term)->first();

        $residual_amount = (! empty($residual_row) && $this->isResidualAllowed($category) === 'Yes')
            ? $residual_row->amount * $this->input['amount_required']
            : 0;

        return min((float) $this->input['balloon_requested'], $residual_amount);
    }

    private function getAgeEOT()
    {
        return InputHelper::getActualAgeAtEOT($this->input);
    }

    private function isResidualAllowed($category)
    {
        $ageEot = $this->getAgeEOT();

        if (
            ($category === 'Motor Vehicles' && $ageEot > 12) ||
            ($category === 'Commercial' && $ageEot > 8) ||
            ($category === 'Trailers' && $ageEot > 10) ||
            ($category === 'Other')
        ) {
            return 'No';
        } else {
            return 'Yes';
        }
    }

    private function getActualTerm()
    {
        return min(60, $this->input['term_requested']);
    }

    private function getBankrupt()
    {
        return ($this->input['previous_bankrupt'] === 'Yes') ? 'Fail' : 'Pass';
    }

    private function getInfringements()
    {
        return ($this->input['credit_history'] === 'Unpaid Infringements') ? 'Fail' : 'Pass';
    }

    private function getFullDocAbnStatus()
    {
        if ($this->input['business_income_verification_method'] == 'Full Documentation') {
            return ($this->input['abn_registered_term'] >= 2) ? 'Pass' : 'Fail';
        }

        return 'Pass';
    }

    private function getLTVKnockoutStatus()
    {
        return ($this->getLTVApplicable() > self::MAX_ALLOWABLE_LTV) ? 'Fail' : 'Pass';
    }

    private function getLeisureGoodsKnockOutStatus()
    {
        if ($this->input['asset_type'] === 'Leisure Goods' && $this->input['business_income_verification_method'] === 'Self Declaration') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getTermKnockOutStatus()
    {
        if ($this->actual_term < 24) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getLoanMinimumKnockOutStatus()
    {
        if ($this->isSelfDec() == 'Yes') {
            if ($this->input['amount_required'] < 20000) {
                return 'Fail';
            }

            return 'Pass';
        }

        if ($this->input['amount_required'] < 15000) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getStreamlineKnockOutStatus()
    {
        if ($this->isSelfDec() == 'Yes') {
            if ($this->applicable_xpress_category === 1 || $this->applicable_xpress_category === 2 || $this->R58 === 'Yes') {
                if ($this->vehicle_age <= 5) {
                    $U24 = 'Pass';
                } else {
                    $U24 = 'Fail';
                }
            } else {
                $U24 = 'Pass';
            }

            if ($this->R59 === 'Yes') {
                if ($this->vehicle_age <= 7) {
                    $U27 = 'Pass';
                } else {
                    $U27 = 'Fail';
                }
            } else {
                $U27 = 'Pass';
            }

            if ($this->naf <= 151000) {
                $U30 = 'Pass';
            } else {
                $U30 = 'Fail';
            }

            if (isset($this->input['quote_type']) && $this->input['quote_type'] == 'quick') { // this is for Inputs!I22=0
                $U31 = 'Pass';
            } else {
                if ($this->input['abn_registered_term'] >= 2 || $this->input['abn_registered_term'] == 0) {
                    $U31 = 'Pass';
                } else {
                    $U31 = 'Fail';
                }
            }

            $U32 = (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes') ? 'Pass' : 'Fail';

            if ($this->input['vendor_type'] === 'Private Sale') {
                if ($this->applicable_xpress_category === 2) {
                    $U33 = 'Pass';
                } else {
                    $U33 = 'Fail';
                }
            } else {
                $U33 = 'Pass';
            }

            if ($this->input['vendor_type'] === 'Sale & Buy Back' || $this->input['vendor_type'] === 'Refinance') {
                $U34 = 'Fail';
            } else {
                $U34 = 'Pass';
            }

            $U35 = 'Pass';

            if ($this->applicable_xpress_category == 'Fail') {
                $U35 = 'Fail';
            }

            $U36 = 'Pass';

            if ($this->input['gst_registered_term'] == 0) {
                $U36 = 'Fail';
            }

            $stream_lines = [$U24, $U27, $U30, $U31, $U32, $U33, $U34, $U35, $U36];

            $count_fail = 0;

            foreach ($stream_lines as $line) {
                if ($line === 'Fail') {
                    $count_fail++;
                }
            }

            if (($count_fail > 0) /* || $this->applicable_xpress_category === 'Fail' */) {
                $this->U38 = 'Fail';

                return 'Fail';
            }

            $this->U38 = 'Pass';

            return 'Pass';
        }

        return 'Pass';
    }

    private function getLowDocLoans()
    {
        return ($this->input['business_income_verification_method'] == 'Full Documentation') ? 'Pass' : 'Pass';
    }

    private function getAssetKnockOutStatus()
    {
        $fail_assets = [
            'Office Equipment - Copiers, Printers, etc',
            'Computer Hardware',
            'POS Systems',
        ];

        if (in_array($this->input['sub_asset_type'], $fail_assets)) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getLoanUsageKnockOutStatus()
    {
        if ($this->input['loan_product'] === 'Commercial Asset') {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getApplicableXpressCategory()
    {
        if ($this->input['asset_type'] === 'Motor Vehicle' && $this->input['vendor_type'] === 'Dealer') {
            $P56 = 'Pass';
        } else {
            $P56 = 'Fail';
        }

        if ($this->input['asset_type'] === 'Motor Vehicle' && $this->input['vendor_type'] === 'Private Sale') {
            $P57 = 'Pass';
        } else {
            $P57 = 'Fail';
        }

        if ($this->input['asset_type'] === 'Yellow Goods'
            || in_array($this->input['sub_asset_type'], [
                'Trailer (truck)',
                'Prime Mover',
                'Rigid Truck (> 4.5t)',
                'Material Handling - Fork Lifts, Scissor Lifts, etc',
            ])
        ) {
            $this->R58 = 'Yes';
            $P58 = 'Pass';
        } else {
            $this->R58 = 'No';
            $P58 = 'Fail';
        }

        if ($this->input['asset_type'] === 'Agricultural Machinery') {
            $this->R59 = 'Yes';
            $P59 = 'Pass';
        } else {
            $this->R59 = 'No';
            $P59 = 'Fail';
        }

        if ($P56 === 'Pass') {
            return 1;
        }

        if ($P57 === 'Pass') {
            return 2;
        }

        if ($P58 === 'Pass' || $P59 === 'Pass') {
            return 3;
        }

        return 'Fail';
    }

    private function getApplicableFullDocRateChart()
    {
        if ($this->applicable_xpress_category === 1 || $this->applicable_xpress_category === 2) {
            return 2;
        }

        return 3;
    }

    private function getNAF()
    {
        return $this->input['amount_required'] +
                $this->actual_broker_fee +
                $this->total_actual_lender_fees;
    }

    private function getActualBrokerFee()
    {
        /* if ($this->input['requested_broker_fee'] < 385)
         {
             return 385;
         }
         if ($this->input['requested_broker_fee'] > self::$maximum_broker_fee)
         {
             return self::$maximum_broker_fee;
         }*/

        if ($this->isSelfDec() == 'Yes') {
            return 350;
        }

        return 175;
    }

    private function getTotalActualFees()
    {
        if ($this->input['vendor_type'] == 'Dealer') {
            return (self::$lender_fee + self::PPSR) - $this->actual_broker_fee;
        }

        return (self::$lender_fee + self::$private_sale_fee + self::PPSR) - $this->actual_broker_fee;
    }

    private function getBaseRate()
    {
        $asset_type = '';
        $column = '';
        $amount = '';

        if ($this->isSelfDec() == 'Yes') {
            $asset_type = 'CHART 1 - EF XPRESS';
            $amount = '20,000 - 150,000';
            $column = 'Fail';

            if ($this->applicable_xpress_category === 1) {
                $column = 'Licenced Dealer';
            }

            if ($this->applicable_xpress_category === 2) {
                $column = 'Private Sale';
            }

            if ($this->applicable_xpress_category === 3) {
                $column = 'Other Equipment';
            }

            if ($this->getActualTerm() <= 48) {
                $amount = '24 - 48';
            } else {
                $amount = '49 - 60';
            }
        } else {
            if ($this->applicable_full_doc_rate_chat === 2) {
                $asset_type = 'CHART 2 - Motor Vehicles';
            }

            if ($this->applicable_full_doc_rate_chat === 3) {
                $asset_type = 'CHART 3 - Plant & Equipment';
            }

            if ($this->input['amount_required'] < 20000) {
                $amount = '15,000 - 20,000';
            } else {
                if ($this->input['amount_required'] < 50000) {
                    $amount = '20,000 - 50,000';
                } else {
                    if ($this->input['amount_required'] < 150000) {
                        $amount = '50,000 - 150,000';
                    } else {
                        $amount = '150,000 - PLUS';
                    }
                }
            }

            if ($this->actual_term <= 36) {
                $column = '24-36 months';
            } elseif ($this->actual_term > 36 && $this->actual_term <= 48) {
                $column = '48 months';
            } elseif ($this->actual_term > 48) {
                $column = '60 months';
            }
        }

        // dd($asset_type,$amount,$column);

        $rate_row = $this->getWestpacBaseRatesTable()->where('asset_type', $asset_type)
            ->where('amount', $amount)
            ->where('column', $column)
            ->first();

        if (! empty($rate_row)) {
            return $rate_row->rate + $this->getRateLoadings();
        } else {
            exit('Error Ref: Westpac cannot find base rate in database');
        }
    }

    private function getBrokerageLoadingRates()
    {
        return [0.00, 0.50, 1.00, 1.50, 2.00, 2.50, 3.00];
    }

    private function getMaxEarnNetOfGst($index)
    {
        return $this->naf * $this->getBrokerageLoadingRates()[$index] / 100;
    }

    private function getMaxEarnNaf($index)
    {
        return $this->naf + $this->getMaxEarnNetOfGst($index);
    }

    private function getMaxEarnPayment($index)
    {
        $rate = $this->base_rate;
        $nper = (int) $this->actual_term;
        $pv = $this->getMaxEarnNaf($index);
        $fv = $this->residual_amount;
        $max_earn_payment = CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->payment_terms);

        return round($max_earn_payment, 2);
    }

    private function getMaxRateToCustomer($index)
    {
        $nper = $this->actual_term;
        $pmt = $this->getMaxEarnPayment($index);
        $pv = $this->naf;
        $fv = $this->residual_amount;

        return CommonHelper::rate($nper, $pmt, $pv, $fv, $this->payment_terms) * 12;
    }

    private function getEarnRates()
    {
        $broker_loading_rates = $this->getBrokerageLoadingRates();
        $earn_rates = [];

        foreach ($broker_loading_rates as $index => $value) {
            $earn_rates[] = $this->getMaxRateToCustomer($index);
        }

        return $earn_rates;
    }

    private function getWritingRate()
    {
        $earn_rates = $this->earn_rates;
        $requested_rate = $this->input['requested_writing_rate'];

        $n = count($earn_rates);

        for ($i = $n - 1; $i >= 0; $i--) {
            if ($requested_rate > $earn_rates[$i]) {
                $this->earn_rate_index = $i;

                return $earn_rates[$i];
            }
        }
        $this->earn_rate_index = 0;

        return $this->base_rate;
    }

    private function getCommissionIncGst($index, $type)
    {
        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                    return $this->getMaxEarnNetOfGst($index) * 1.1;
                }

                return $this->getAsPercentageA()['brokerage'] * 1.1;

            case 'base':
                return $this->getMaxEarnNetOfGst($index) * 1.1;

            case 'max':
                return $this->getMaxEarnNetOfGst($index) * 1.1;

            default:
                // code...
                break;
        }
    }

    private function getMaximumRate()
    {
        return max($this->earn_rates);
    }

    private function getRateLoadings()
    {
        if ($this->isSelfDec() == 'Yes' || $this->vehicle_age < 4) {
            return 0;
        }

        return 0.75;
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

    private function getRetailValue()
    {
        return (data_get($this->input, 'vehicle_condition') == 'New') ? data_get($this->input, 'dealer_retail') : data_get($this->input, 'retail_value');
    }

    private function getLTVOffRetail()
    {
        $amountRequired = (float) data_get($this->input, 'amount_required');
        $retailValue = (float) $this->getRetailValue();

        if ($retailValue == 0) {
            return 0;
        }

        return ($amountRequired / $retailValue) * 100;
    }

    private function getLTVApplicable()
    {
        return $this->getLTVOffRetail();
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $naf = $this->getNAF();

        $variables['max_brokerage_percent_naf'] = 3;

        $variables['max_brokerage_dollar_naf'] = $variables['max_brokerage_percent_naf'] * $naf / 100;

        $variables['max_brokerage_naf_fees'] = $variables['max_brokerage_dollar_naf'] / $naf;

        $variables['requested_ex_fees'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] / $naf : 0;

        $variables['actual'] = min($variables['max_brokerage_naf_fees'], $variables['requested_ex_fees']);

        $variables['brokerage'] = ($variables['actual'] * $naf);

        return $variables;
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $baseRate = $this->getBaseRate();
        $percentage = $this->getAsPercentageA();
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getResidualAmount();
        $paymentTerms = $this->getPaymentTerms();
        $naf = $this->getNAF();

        $variables['lender_rate'] = $baseRate;

        $variables['naf_inc_brokerage'] = $percentage['brokerage'] + $naf;

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($actualTerm, $variables['payment'], $naf, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }
}
