<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Metro
{
    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 0;

    const PRIVATE_SALE_FEE = 110;

    const MAX_ALLOWABLE_LTV = 110;

    const RATE_LOADINGS = [
        'Asset older than 5 years at beginning of term' => 0.75,
        'Asset older than 10 years at end of term' => 0.75,
        'Private Sale' => 0.75,
        'Sale / Hire back < 90 Days' => 0.75,
        'Other Equipment' => 2.0,
        'Non-Property Owner' => 1.0,
    ];

    const RATE_DISCOUNTS = [
        'Electric Vehicle' => -1.0,
        'Solar Equipment' => -1.0,
    ];

    protected $model;

    protected $name = 'Metro';

    protected $naf;

    protected $base_rate;

    protected $maximum_rate;

    protected $writing_rate;

    protected $actual_term;

    protected $residual_amount;

    protected $actual_broker_fee;

    protected $maximum_broker_fee;

    protected $writing_rate_no_rules;

    protected $max_earn_rate_allowed;

    protected $total_actual_lender_fees;

    protected $brokerage_loading;

    public function __construct(protected $input)
    {
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->model = QuoteLender::where('name', $this->name)->first();

        Cache::put(
            'MetroBaseRatesTable',
            DB::connection('quotes')->table('metro_base_rates')->get(),
            120
        );
        Cache::put(
            'MetroAllowableResidualsTable',
            DB::connection('quotes')->table('metro_allowable_residuals')->get(),
            120
        );
        Cache::put(
            'MetroBrokerageLoadingTable',
            DB::connection('quotes')->table('metro_brokerage_loading')->get(),
            120
        );

        if (! Cache::has('MetroQuoteLenderVariableTable')) {
            Cache::put('MetroQuoteLenderVariableTable', DB::connection('quotes')->table('quote_lender_variables')->where('quote_lender_id', $this->model->id)->get(), 120);
        }
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getMetroBaseRatesTable()
    {
        return collect(Cache::get('MetroBaseRatesTable', function () {
            DB::connection('quotes')->table('metro_base_rates')->get();
        }));
    }

    public function getMetroAllowableResidualsTable()
    {
        return collect(Cache::get('MetroAllowableResidualsTable', function () {
            DB::connection('quotes')->table('metro_allowable_residuals')->get();
        }));
    }

    public function getMetroBrokerageLoadingTable()
    {
        return collect(Cache::get('MetroBrokerageLoadingTable', function () {
            DB::connection('quotes')->table('metro_brokerage_loading')->get();
        }));
    }

    public function getOutput()
    {
        $output['name'] = $this->model->name;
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
        $this->calculateForKnockouts();
        // Quotable?
        $output['quotable'] = 'No';
        $knockouts = $this->getKnockOuts();

        if (! in_array('Fail', $knockouts)) {
            $output['quotable'] = 'Yes';
            $this->calculateVariables();
        } else {
            return $output;
        }

        $rates = $this->getRates();
        // Actual Payment
        $output['actual_payment'] = [
            'Base Rate' => $rates['actual']['base-rate'],
            'Customer Rate' => $rates['actual']['customer-rate'],
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->writing_rate, 'actual'),
            'Commission Inc GST' => $this->getCommissionIncGST($rates['actual']['customer-rate'], 'actual'),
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
            'Base Rate' => $rates['base']['base-rate'],
            'Customer Rate' => $rates['base']['customer-rate'],
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->base_rate, 'base'),
            'Commission Inc GST' => $this->getCommissionIncGST($rates['base']['customer-rate'], 'base'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->maximum_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        // Max Rate Payment
        $output['max_rate_payment'] = [
            'Base Rate' => $rates['max']['base-rate'],
            'Customer Rate' => $rates['max']['customer-rate'],
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->max_earn_rate_allowed, 'max'),
            'Commission Inc GST' => $this->getCommissionIncGST($rates['max']['customer-rate'], 'max'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->maximum_broker_fee,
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

    public function getMonthlyPayment($rate, $type)
    {
        $writingRate = $this->max_earn_rate_allowed;

        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                    return $this->getBrokerageLoading('max_earn_payment', $rate);
                }

                return $this->getAsPercentageB()['payment'];

            case 'base':
                return $this->getBrokerageLoading('max_earn_payment', $rate);

            case 'max':
                return $this->getBrokerageLoading('max_earn_payment', $writingRate);

            default:
                return 0;
        }
    }

    public function getRates()
    {
        $earnRateKeys = array_keys($this->brokerage_loading);
        $lastKey = count($this->brokerage_loading) - 1;
        $actualRates = $this->getActualRate();

        return [
            'actual' => [
                'base-rate' => (float) $this->getBrokerageLoading('lender_rate', $actualRates['customer_rate']),
                'customer-rate' => (float) $actualRates['customer_rate'],
            ],
            'base' => [
                'base-rate' => (float) $this->base_rate,
                'customer-rate' => (float) $this->base_rate,
            ],
            'max' => [
                'base-rate' => (float) $this->getBrokerageLoading('lender_rate', $this->max_earn_rate_allowed),
                'customer-rate' => (float) $this->max_earn_rate_allowed,
            ],
        ];
    }

    public function getBrokerageLoading($columnName, $rate)
    {
        $key = array_search($rate, array_column($this->brokerage_loading, 'max_rate_to_customer'));
        $earnRates = array_keys($this->brokerage_loading);

        return $this->brokerage_loading[$earnRates[$key]][$columnName];
    }

    public function getKnockOuts()
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus();			// Not less than 24 months
        $knockOuts['Loan Usage'] = $this->getLoanUsageStatus();			// Commercial Only
        $knockOuts['LTV'] = $this->getLTVStatus();						// 110% max using retail
        $knockOuts['Asset Type'] = $this->getAssetTypeKnockOutStatus();	// No Bikes, Marine, or Other Leisure
        $knockOuts['Loan Size'] = $this->getLoanSizeKnockOutStatus();	// Max = 500k
        $knockOuts['Loan Minimum'] = $this->getLoanMinimumKnockOutStatus();	// Min Chart A & C = 5000, Chart B = 10000
        $knockOuts['Streamline'] = $this->getSelfDeclarationKnockOutStatus();	// Min Chart A & C = 5000, Chart B = 10000
        $knockOuts['Full Doc ABN'] = $this->getFullDocAbnStatus(); // Must be min 24 months ABN
        $knockOuts['Bankrupt'] = $this->getBankruptKnockoutStatus(); // Cant be ex bankrupt
        $knockOuts['Defaults'] = $this->getDefaultCreditHistory(); // Cant have any defaults

        return $knockOuts;
    }

    public function getRateLoadings(): float
    {
        $rate = 0.0;

        if (InputHelper::getVehicleAge($this->input) > 5) {
            $rate += self::RATE_LOADINGS['Asset older than 5 years at beginning of term'];
        }

        if ($this->getActualAgeAtEOT() > 10) {
            $rate += self::RATE_LOADINGS['Asset older than 10 years at end of term'];
        }

        if (in_array($this->input['vendor_type'], ['Private Sale', 'Refinance'])) {
            $rate += self::RATE_LOADINGS['Private Sale'];
        }

        if ($this->input['vendor_type'] === 'Sale & Buy Back') {
            $rate += self::RATE_LOADINGS['Sale / Hire back < 90 Days'];
        }

        if ($this->input['asset_type'] === 'Other Equipment') {
            $rate += self::RATE_LOADINGS['Other Equipment'];
        }

        if ($this->isPropertyOwner() === false) {
            $rate += self::RATE_LOADINGS['Non-Property Owner'];
        }

        if ($this->input['amount_required'] < 90000) {
            if ($this->input['vehicle_condition'] === 'New' && $this->input['electric_vehicle'] === 'Full Electric') {
                $rate += self::RATE_DISCOUNTS['Electric Vehicle'];
            }
        }

        if ($this->input['sub_asset_type'] === 'Solar Equipment') {
            $rate += self::RATE_DISCOUNTS['Solar Equipment'];
        }

        return $rate;
    }

    public function isPropertyOwner(): bool
    {
        return in_array($this->input['residential_status'], ['Mortgage', 'Own Outright'])
            || $this->input['property_owner'] === 'Yes';
    }

    private function calculateForKnockouts()
    {
        $this->maximum_broker_fee = 495;
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->total_actual_lender_fees = $this->getTotalActualFees();
        $this->naf = $this->getNAF();
        $this->actual_term = $this->getActualTerm();
        $this->getBrokerageLoadingArray();
    }

    private function calculateVariables()  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->base_rate = $this->getBaseRate();
        $this->residual_amount = $this->getResidualAmount();
        $this->writing_rate = $this->getWritingRate();
        $this->maximum_rate = $this->getMaximumRate();
    }

    private function getCommissionIncGST($rate, $type)
    {
        switch ($type) {
            case 'actual':
                if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                    return $this->getBrokerageLoading('max_earn_net_gst', $rate) * 1.1;
                }

                return $this->getAsPercentageA()['brokerage_gst'] * 1.1;

            case 'base':
                return $this->brokerage_loading[0]['max_earn_net_gst'] * 1.1;

            case 'max':
                return $this->getBrokerageLoading('max_earn_net_gst', $rate) * 1.1;

            default:
                return 0;
        }
    }

    private function getActualRate()
    {
        $actual = [];

        if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
            $actual['customer_rate'] = $this->writing_rate;
            $actual['base_rate'] = $this->getBrokerageLoading('lender_rate', $this->base_rate);
        } else {
            $actual['customer_rate'] = $this->getAsPercentageB()['customer_rate'];
            $actual['base_rate'] = $this->getAsPercentageB()['lender_rate'];
        }

        return $actual;
    }

    private function getBrokerageLoadingArray()
    {
        $baseRate = $this->getBaseRate();
        $brokerageLoadingTable = $this->getMetroBrokerageLoadingTable();
        $naf = $this->getNAF();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = CommonHelper::getPaymentTermsType($this->input['payment_terms']);

        foreach ($brokerageLoadingTable as $key => $value) {
            $earnRate = $value->earn_rate;
            $lenderRate = $value->lender_rate;

            $this->brokerage_loading[$key]['earn_rate'] = $earnRate;
            $this->brokerage_loading[$key]['max_earn_net_gst'] = ($naf * ($earnRate / 100));
            $this->brokerage_loading[$key]['lender_rate'] = ($lenderRate * 100 + $baseRate);
            $this->brokerage_loading[$key]['max_earn_naf'] = ($naf * $this->getMaxEarnNafPercent()[$key] / 100) + $naf + $this->brokerage_loading[$key]['max_earn_net_gst'];
            $this->brokerage_loading[$key]['max_earn_payment'] = CommonHelper::pmt($this->brokerage_loading[$key]['lender_rate'] / 12, $this->actual_term, $this->brokerage_loading[$key]['max_earn_naf'], $residualAmount, $paymentTerms);
            $this->brokerage_loading[$key]['max_rate_to_customer'] = round(CommonHelper::rate($this->actual_term, $this->brokerage_loading[$key]['max_earn_payment'], $naf, $residualAmount, $paymentTerms) * 12, 2);
        }
    }

    private function getMaxEarnNafPercent()
    {
        return [
            0,
            0.0125,
            0.025,
            0.0375,
            0.05,
            0.0625,
            0.075,
            0.0875,
            0.1,
            0.1125,
            0.125,
            0.1375,
            0.15,
            0.1625,
            0.175,
            0.1875,
            0.2,
        ];
    }

    private function getResidualAmount()
    {
        if ($this->getMaxAllowableResidual() == null) {
            return null;
        }
        $residualAmount = min(
            (float) $this->input['balloon_requested'],
            (float) $this->getMaxAllowableResidual()
        );

        return $residualAmount;
    }

    private function getMaxAllowableResidual()
    {
        return $this->getResidualAllowedPercentage() * $this->input['amount_required'];
    }

    private function getResidualAllowedPercentage()
    {
        // Get Type
        $type = '';

        if ($this->input['asset_type'] == 'Motor Vehicle') {
            $type = 'Motor Vehicles';
        } elseif (
            $this->input['asset_type'] == 'Other Equipment' ||
            $this->input['asset_type'] == 'Leisure Goods'
        ) {
            $type = 'Leisure Goods and Other Equipment';
        } elseif ($this->input['asset_type'] == 'Heavy Vehicles') {
            $type = 'Trucks and Trailers';
        } else {
            $type = 'Yellow Goods and Agricultural';
        }

        // Get Term
        $term = $this->actual_term;

        if ($term > 60) {
            $term = '>60';
        } elseif ($term > 48) {
            $term = '60';
        } elseif ($term > 36) {
            $term = '48';
        } elseif ($term > 24) {
            $term = '36';
        } elseif ($term > 12) {
            $term = '24';
        } else {
            $term = '12';
        }

        // Get result
        return $this->getMetroAllowableResidualsTable()
            ->where('type', (string) $type)
            ->where('term', (string) $term)
            ->value('residual') ?: 0;
    }

    private function getActualTerm()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle') {
            return $this->getAdjustedAcceptableTermAsset(2);
        }

        if (in_array($this->input['asset_type'], ['Other Equipment', 'Leisure Goods'])) {
            return $this->getAdjustedAcceptableTermAsset(3);
        }

        return $this->getAdjustedAcceptableTermAsset(1);
    }

    private function getMaxAgeAtEOTAsset($type)
    {
        if ($type == 1) {
            if ($this->input['business_income_verification_method'] != 'Self Declaration') {
                return 15;
            }
        }

        if ($type == 2) {
            if (
                $this->input['business_income_verification_method'] == 'Self Declaration' &&
                $this->input['vendor_type'] == 'Private Sale'
            ) {
                return 12;
            }
        }

        return 12;
    }

    private function getAdjustedAcceptableTermAsset($type)
    {
        $toCompare[] = 60;
        $requested_age_at_eot = InputHelper::getRequestedAgeAtEOT($this->input);
        $max_age_at_eot = $this->getMaxAgeAtEOTAsset($type);

        if ($requested_age_at_eot <= $max_age_at_eot) {
            $toCompare[] = (int) $this->input['term_requested'];
        } else {
            $toCompare[] = (int) (
                InputHelper::getTermYears($this->input) - (
                    $requested_age_at_eot -
                    $max_age_at_eot
                )
            ) * 12;
        }

        if ($type !== 2 && $this->naf < 10000) {
            $toCompare[] = 48;
        }

        if ($type == 3 && $this->input['sub_asset_type'] == 'Solar Equipment') {
            return $this->input['term_requested'];
        }

        return min($toCompare);
    }

    private function getDefaultCreditHistory()
    {
        return ($this->input['credit_history'] == 'No Infringements') ? 'Pass' : 'Fail';
    }

    private function getBankruptKnockoutStatus()
    {
        return ($this->input['previous_bankrupt'] != 'Yes') ? 'Pass' : 'Fail';
    }

    private function getFullDocAbnStatus()
    {
        if ($this->input['business_income_verification_method'] == 'Full Documentation') {
            return ($this->input['abn_registered_term'] >= 2) ? 'Pass' : 'Fail';
        }

        return 'Pass';
    }

    private function getSelfDeclarationKnockOutStatus()
    {
        if ($this->isSelfDec()) {
            return $this->getStreamlineKnockOutStatus();
        }

        return 'Pass';
    }

    private function getStreamlineKnockOutStatus()
    {
        $result = [];

        // Cars, Commercial Vehicles, Heavy Vehicles (ex Prime Movers) and Trailers
        // Max 100k MV
        if ($this->input['asset_type'] == 'Motor Vehicle') {
            if ($this->naf <= 150000) {
                array_push($result, 'Pass');
            } else {
                array_push($result, 'Fail');
            }
        }

        // HeavyVehicle - Max 250k Dealer or 150k Private
        if ($this->input['asset_type'] == 'Heavy Vehicles') {
            if ($this->naf <= 250000 && $this->input['vendor_type'] == 'Dealer') {
                array_push($result, 'Pass');
            } elseif ($this->naf <= 150000 && $this->input['vendor_type'] == 'Private Sale') {
                array_push($result, 'Pass');
            } else {
                array_push($result, 'Fail');
            }
        } else {
            array_push($result, 'Pass');
        }

        // Wheel Equipment
        if (in_array($this->input['asset_type'], ['Yellow Goods', 'Agricultural Machinery']) || $this->input['sub_asset_type'] == 'Material Handling - Fork Lifts, Scissor Lifts, etc') {
            if ($this->naf <= 250000 && $this->input['vendor_type'] == 'Dealer') {
                array_push($result, 'Pass');
            } elseif ($this->naf <= 150000 && $this->input['vendor_type'] == 'Private Sale') {
                array_push($result, 'Pass');
            } else {
                array_push($result, 'Fail');
            }
        } else {
            array_push($result, 'Pass');
        }

        // Mining, Prime Movers, Leisure, Other Equipment, NOT ELIGIBLE
        if (in_array($this->input['sub_asset_type'], [
            'Motorbike - Road Registered',
            'Trail Bike - Unregistered',
            'Motorhome',
            'Other Leisure',
            'Prime Mover',
            'Medical Equipment'])
            || InputHelper::isMarine($this->input)
            || InputHelper::isOtherEquipment($this->input)
            && ($this->input['sub_asset_type'] != 'Solar Equipment')
        ) {
            array_push($result, 'Fail');
        }

        // Low doc rules for Agri,Industrial Plant
        $vehicleAge = InputHelper::getVehicleAge($this->input);

        if (in_array($this->input['sub_asset_type'], ['Industrial Plant - Lathes, Presses, etc', 'Solar Equipment'])) {
            if (! ($this->naf <= 100000 && $this->input['vendor_type'] == 'Dealer' && $vehicleAge <= 3)) {
                array_push($result, 'Fail');
            }
        }

        // GST reg > 2 years

        if (! empty($this->input['abn_registered_term']) && $this->input['abn_registered_term'] > 0 && $this->input['gst_registered_term'] < 2) {
            array_push($result, 'Fail');
        }

        // Asset backed - OR Dealer Car and Heavy Vehicle Deals 30% Deposit
        if ($this->isPropertyOwner()) {
            array_push($result, 'Pass');
        } elseif ($this->input['deposit'] > ($this->input['vehicle_purchase_price'] * 0.3)) {
            array_push($result, 'Pass');
        } else {
            array_push($result, 'Fail');
        }

        // No sale & buy back
        if ($this->input['vendor_type'] == 'Sale & Buy Back' || $this->input['vendor_type'] == 'Refinance') {
            array_push($result, 'Fail');
        }

        return in_array('Fail', $result) ? 'Fail' : 'Pass';
    }

    private function getRetailValue()
    {
        return $this->input['vehicle_condition'] == 'New' ? ($this->input['dealer_retail'] ?: 0) : ($this->input['retail_value'] ?: 0);
    }

    private function getLTVStatus()
    {
        if ($this->getRetailValue() == 0) {
            return 'Pass';
        }

        if ($this->input['asset_type'] == 'Motor Vehicle' &&
            (self::MAX_ALLOWABLE_LTV + 1) <= $this->getLTVApplicable()) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getLoanUsageStatus()
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getTermKnockOutStatus()
    {
        if ($this->input['sub_asset_type'] == 'Solar Equipment') {
            return 'Pass';
        }

        if ($this->actual_term < 24) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getLoanMinimumKnockOutStatus()
    {
        if (($this->input['asset_type'] == 'Motor Vehicle' || $this->input['asset_type'] == 'Other Equipment') && ($this->naf > 5000)) {
            return 'Pass';
        } else {
            if ($this->naf < 10000) {
                return 'Fail';
            } else {
                return 'Pass';
            }
        }
    }

    private function getLoanSizeKnockOutStatus()
    {
        return ($this->getNAF() > 1000000) ? 'Fail' : 'Pass';
    }

    private function getAssetTypeKnockOutStatus()
    {
        $isSolar = ($this->input['sub_asset_type'] == 'Solar Equipment' && $this->input['vehicle_condition'] !== 'New');

        if ($isSolar) {
            return (InputHelper::isBike($this->input) ||
                        InputHelper::isMarine($this->input) ||
                        InputHelper::isOtherLeisure($this->input) ||
                        InputHelper::isOtherEquipment($this->input))
                    ? 'Fail' : 'Pass';
        }

        return 'Pass';
    }

    private function getLTVApplicable()
    {
        return $this->getRetailValue() != 0 ? $this->naf / $this->getRetailValue() : 0;
    }

    private function getNAF()
    {
        return $this->input['amount_required'] +
            $this->actual_broker_fee +
            $this->total_actual_lender_fees;
    }

    private function getActualBrokerFee()
    {
        return min($this->maximum_broker_fee, $this->input['requested_broker_fee']);
    }

    private function getTotalActualFees()
    {
        return ($this->input['vendor_type'] != 'Dealer') ? (self::PPSR + self::PRIVATE_SALE_FEE + $this->getLenderFee()) : $this->getLenderFee();
    }

    private function getLenderFee()
    {
        return max(
            275,
            $this->actual_broker_fee
        );
    }

    private function getWritingRateNoMaxEarnRule()
    {
        $earnRateList = $this->brokerage_loading;
        $earnRates = array_reverse($earnRateList);
        $requestedRate = $this->input['requested_writing_rate'];

        foreach ($earnRates as $key => $rate) {
            if ($requestedRate >= $rate['max_rate_to_customer']) {
                return $rate['max_rate_to_customer'];
            }
        }

        return $this->base_rate;
    }

    private function getWritingRate()
    {
        $key = array_search($this->getMaxBrokerage(), array_column($this->brokerage_loading, 'earn_rate'));
        $this->max_earn_rate_allowed = $this->brokerage_loading[$key]['max_rate_to_customer'];

        return min($this->getWritingRateNoMaxEarnRule(), $this->max_earn_rate_allowed);
    }

    private function getActualResidualAmount()
    {
        return min(
            $this->getMaxAllowableResidual(),
            $this->input['balloon_requested']
        );
    }

    private function getMaximumRate()
    {
        return $this->max_earn_rate_allowed;
    }

    private function getBaseRate()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle') {
            $chartNo = 1;
        } elseif ($this->input['asset_type'] == 'Heavy Vehicles') {
            $chartNo = 2;
        } else {
            $chartNo = 3;
        }

        return $this->getBaseRateByCategory($chartNo) + $this->getRateLoadings();
    }

    private function getActualAgeAtEOT()
    {
        return ($this->actual_term / 12) + InputHelper::getVehicleAge($this->input);
    }

    private function getBaseRateByCategory($category)
    {
        $amount_financed_from = '0';
        $amount_financed_to = '0';

        $NAF = $this->naf;

        // chart 1
        if ($category == 1) {
            if ($NAF < 10000) {
                $amount_financed_from = '5000';
                $amount_financed_to = '9999.99';
            } elseif ($NAF < 20000) {
                $amount_financed_from = '10000';
                $amount_financed_to = '19999.99';
            } else {
                $amount_financed_from = '20000';
                $amount_financed_to = '200000';
            }
        }

        if ($category == 2) {
            if ($NAF < 20000) {
                $amount_financed_from = '10000';
                $amount_financed_to = '19999.99';
            } else {
                $amount_financed_from = '20000';
                $amount_financed_to = '200000';
            }
        }

        if ($category == 3) {
            if ($NAF < 10000) {
                $amount_financed_from = '5000';
                $amount_financed_to = '9999.99';
            } elseif ($NAF < 20000) {
                $amount_financed_from = '10000';
                $amount_financed_to = '19999.99';
            } else {
                $amount_financed_from = '20000';
                $amount_financed_to = '200000';
            }
        }

        // Set Amount financed To & From
        /*if ( $NAF < 5000 ||  $NAF > 200000 ) {
            return null;
        } elseif ( $NAF < 10000 ) {
            $amount_financed_from = '5000';
            $amount_financed_to = '9999.99';
        } elseif ( $NAF <  20000  ) {
            $amount_financed_from = '10000';
            $amount_financed_to = '19999.99';
        } else {
            $amount_financed_from = '20000';
            $amount_financed_to = '200000';
        }*/

        // Set Term
        if ($this->actual_term < 35) {
            $term = '12-24';
        } elseif ($this->actual_term < 59) {
            $term = '36-48';
        } else {
            $term = '60';
        }

        // dd($amount_financed_from,$amount_financed_to, $term, $category );

        // Get Rate
        $result = $this->getMetroBaseRatesTable()
            ->where('category', (string) $category)
            ->where('amount_financed_to', (string) $amount_financed_to)
            ->where('amount_financed_from', (string) $amount_financed_from)
            ->where('term', (string) $term)
            ->first();

        if ($result == null) {
            return 0;
        }

        return $result->rate;
    }

    private function getSupportingDocs()
    {
        return ['Please check with lender.'];
    }

    private function getMaxBrokerage()
    {
        if ($this->input['amount_required'] <= 30000) {
            return 8; // 8%
        } elseif ($this->input['amount_required'] > 30000 && $this->input['amount_required'] <= 65000) {
            return 7; // 7%
        } elseif ($this->input['amount_required'] > 65000 && $this->input['amount_required'] <= 110000) {
            return 6; // 6%
        } elseif ($this->input['amount_required'] > 110000 && $this->input['amount_required'] <= 165000) {
            return 5; // 5%
        } elseif ($this->input['amount_required'] > 165000 && $this->input['amount_required'] <= 330000) {
            return 4; // 4%
        } elseif ($this->input['amount_required'] > 330000) {
            return 3; // 3%
        }

        return 0;
    }

    private function getAsPercentageA()
    {
        $variables = [];

        $variables['max_brokerage_naf'] = ($this->getMaxBrokerage() * $this->naf) / 100;

        $variables['requested'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] : 0;

        $variables['actual'] = min($variables['max_brokerage_naf'], $variables['requested']);

        $variables['brokerage_naf_fee'] = $variables['actual'] / $this->naf * 100;

        $variables['rate_addon'] = $this->getRateAddOn(round($variables['brokerage_naf_fee'], 2));

        $variables['brokerage_gst'] = $variables['actual'];

        $variables['brokerage_multiplier'] = ($variables['brokerage_naf_fee'] * 0.025);

        return $variables;
    }

    private function getRateAddOn($brokerageNafFee)
    {
        if ($brokerageNafFee > 7) {
            return 2;
        } elseif ($brokerageNafFee > 6) {
            return 1.5;
        } elseif ($brokerageNafFee > 5) {
            return 1;
        } elseif ($brokerageNafFee > 4) {
            return 0.5;
        }

        return 0;
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $baseRate = $this->getBaseRate();
        $percentage = $this->getAsPercentageA();
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = CommonHelper::getPaymentTermsType($this->input['payment_terms']);

        $variables['lender_rate'] = $baseRate + $percentage['rate_addon'];

        $variables['naf_inc_brokerage'] = ($this->naf * $percentage['brokerage_multiplier'] / 100) + $this->naf + $percentage['brokerage_gst'];

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($actualTerm, $variables['payment'], $this->naf, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }

    private function isSelfDec()
    {
        return in_array($this->input['business_income_verification_method'], ['Self Declaration', 'Lite Documentation']);
    }
}
