<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Capital
{
    const PRIVATE_CHATTEL_MORTGAGE = 500;

    const ppsr = 0;

    const MONTHLY_ACCOUNT_FEE = 0;

    const MAX_ALLOWABLE_LTV = 130;

    const BANK_SETUP_FEE = 281;

    const CHATTEL_MORTGAGE_LENDER_FEE = 500;

    protected $model;

    protected $name = 'Capital';

    protected $naf;

    protected $base_rate;

    protected $maximum_rate;

    protected $writing_rate;

    protected $actual_term;

    protected $residual_amount;

    protected $actual_broker_fee;

    protected $maximum_broker_fee;

    protected $rate_chart_number;

    protected $total_actual_lender_fees;

    public function __construct(protected $input)
    {
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->model = QuoteLender::where('name', $this->name)->first();

        if (! Cache::has('CapitalBaseRatesTable')) {
            Cache::put('CapitalBaseRatesTable', DB::connection('quotes')->table('capital_base_rates')->get(), 120);
        }

        if (! Cache::has('CapitalAllowableResidualsTable')) {
            Cache::put('CapitalAllowableResidualsTable', DB::connection('quotes')->table('capital_allowable_residuals')->get(), 120);
        }

        if (! Cache::has('CapitalBrokerageLoadingTable')) {
            Cache::put('CapitalBrokerageLoadingTable', DB::connection('quotes')->table('capital_brokerage_loading')->get(), 120);
        }

        if (! Cache::has('CapitalQuoteLenderVariableTable')) {
            Cache::put('CapitalQuoteLenderVariableTable', DB::connection('quotes')->table('quote_lender_variables')->where('quote_lender_id', $this->model->id)->get(), 120);
        }
    }

    public function getModel()
    {
        return $this->model;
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

        if (! in_array('Fail', $this->getKnockOuts())) {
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
            'Commission Inc GST' => $this->getCommissionIncGST('actual'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->maximum_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            'Risk Fee' => 0,
            'PPSR Fee' => self::ppsr,
        ];

        // Base Rate Payment
        $output['base_rate_payment'] = [
            'Base Rate' => $rates['base']['base-rate'],
            'Customer Rate' => $rates['base']['base-rate'],
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->base_rate, 'base'),
            'Commission Inc GST' => $this->getCommissionIncGST('base'),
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
            'Monthly Payment' => $this->getMonthlyPayment($this->maximum_rate, 'maximum'),
            'Commission Inc GST' => $this->getCommissionIncGST('maximum'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->maximum_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        $output['variables'] = [
            'ppsr' => self::ppsr,
            'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
            'setup_risk_fee' => $this->total_actual_lender_fees - self::ppsr,
        ];

        //  dd($this->getKnockOuts(),$output);
        return $output;
    }

    public function getRates()
    {
        $requestedWritingRate = InputHelper::checkInputValue($this->input, 'requested_writing_rate');
        $percentageB = $this->getAsPercentageB();

        return [
            'actual' => [
                'base-rate' => (float) ($requestedWritingRate) ? $this->getLenderBaseRateLookup() : $percentageB['lender_rate'],
                'customer-rate' => (float) ($requestedWritingRate) ? $this->writing_rate : $percentageB['customer_rate'],
            ],
            'base' => [
                'base-rate' => (float) $this->base_rate,
                'customer-rate' => (float) $this->base_rate,
            ],
            'max' => [
                'base-rate' => (float) $this->getBaseMaximumRate(),
                'customer-rate' => (float) $this->maximum_rate,
            ],
        ];
    }

    public function getLenderBaseRateLookup()
    {
        $i = ($this->getLenderAssetType() != 'Tertiary Assets' && InputHelper::getVehicleAge($this->input) <= 7) ? 6 : 7;

        $brokerageLoading = (float) $this->getCapitalBrokerageLoadingTable()
            ->where('id', $i)
            ->first()->lender_rate;

        return $this->getBaseRate() + ($brokerageLoading * 100);
    }

    public function getKnockOuts()
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus();			// Not less than 24 months or more than 60 months
        $knockOuts['Credit History'] = $this->getCreditHistoryKnockOutStatus();
        $knockOuts['GST Min Registration'] = $this->getGSTMinRegistrationStatus();
        $knockOuts['LTV'] = $this->getLTVStatus();						// 110% max using retail
        $knockOuts['Tertiary Assets'] = $this->getTertiaryAssets(); // Must be new
        $knockOuts['Loan Size'] = $this->getLoanSizeKnockOutStatus();	// Max = 200k; Min Chart A & C = 5000, Chart B = 10000
        $knockOuts['Leisure Asset Knockout'] = $this->getAssetTypeKnockOutStatus();	// Wont Do Leisure
        $knockOuts['Loan Type'] = $this->getLoanUsageStatus();			// Commercial Only
        $knockOuts['Low Doc Loans'] = $this->getLowDocLoans();
        $knockOuts['Full Doc ABN'] = $this->getFullDocAbnStatus(); // Must be min 24 months ABN
        $knockOuts['Bankrupt'] = $this->getBankruptKnockoutStatus(); // Cant be ex-bankrupt

        return $knockOuts;
    }

    private function getCapitalBaseRatesTable()
    {
        return collect(Cache::get('CapitalBaseRatesTable', function () {
            DB::connection('quotes')->table('capital_base_rates')->get();
        }));
    }

    private function getCapitalAllowableResidualsTable()
    {
        return collect(Cache::get('CapitalAllowableResidualsTable', function () {
            DB::connection('quotes')->table('capital_allowable_residuals')->get();
        }));
    }

    private function getCapitalBrokerageLoadingTable()
    {
        return collect(Cache::get('CapitalBrokerageLoadingTable', function () {
            DB::connection('quotes')->table('capital_brokerage_loading')->get();
        }));
    }

    private function calculateForKnockouts()
    {
        $this->maximum_broker_fee = 250;
        $this->actual_term = $this->getActualTerm();
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->total_actual_lender_fees = $this->getTotalActualFees();
        $this->naf = $this->getNAF();
    }

    private function calculateVariables()  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->base_rate = $this->getBaseRate();
        $this->residual_amount = $this->getResidualAmount();
        $this->maximum_rate = $this->getMaximumRate();
        $this->writing_rate = $this->getWritingRate();
    }

    private function getCommissionIncGST($type)
    {
        if ($type == 'maximum') {
            return $this->getMaxEarnIncGST(7);
        } elseif ($type == 'actual') {
            if (InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                return $this->getActualBrokerageIncGST();
            }

            return $this->getAsPercentageA()['brokerage'] * 1.1;
        }

        return $this->getMaxEarnIncGST(1);
    }

    private function getActualBrokerageIncGST()
    {
        $brokerageLoading = $this->getBrokerageLoadingArray();
        $row = (string) round($this->writing_rate, 4);

        if (! isset($brokerageLoading[$row])) {
            return 0;
        }

        return $brokerageLoading[$row]['max_earn_inc_gst'];
    }

    private function getBrokerageLoadingArray()
    {
        $brokerageLoading = [];

        for ($i = 1; $i < 10; $i++) {
            $ref = (string) round($this->getMaxRateToCustomer($i), 4);
            $brokerageLoading[$ref]['max_earn_inc_gst'] = $this->getMaxEarnIncGST($i);
        }

        return $brokerageLoading;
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

        return CommonHelper::pmt($rate / 12, $nper, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms'])) + $fee;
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

    private function getLenderAssetType()
    {
        $subAssetType = (isset($this->input['sub_asset_type'])) ? $this->input['sub_asset_type'] : '';
        $assetType = $this->input['asset_type'];

        $assetTypes = [
            'Heavy Vehicles',
            'Agricultural Machinery',
            'Yellow Goods',
        ];

        $subAssetTypes = [
            'Caravan',
            'Motorhome',
            'Material Handling - Fork Lifts, Scissor Lifts, etc',
            'Medical Equipment',
        ];

        // Get Type
        if ($assetType == 'Motor Vehicle') {
            return 'Motor Vehicles';
        }

        if (in_array($assetType, $assetTypes) || in_array($subAssetType, $subAssetTypes)) {
            return 'Primary Assets New';
        }

        if ($this->input['vehicle_condition'] == 'New' && $subAssetType == 'Industrial Plant - Lathes, Presses, etc') {
            return 'Secondary Assets';
        }

        if (in_array($subAssetType, [
            'Office Equipment - Copiers, Printers, etc',
            'Computer Hardware',
            'POS Systems',
            'Solar Equipment',
            'Other - Not Listed',
        ])
        ) {
            return 'Tertiary Assets';
        }

        return 'Primary Assets New';
    }

    private function getResidualAllowedPercentage()
    {
        if ($this->actual_term > 60) {
            return 0;
        }

        $type = $this->getResidualAssetType();

        if (empty($type)) {
            return 0;
        }

        if (substr($type, 0, 14) == 'Primary Assets') {
            $type = 'Primary Assets';
        }

        $vehicleAge = InputHelper::getVehicleAge($this->input);

        // get the term column
        if (in_array($type, ['Motor Vehicles', 'Primary Assets'])) {
            if ($vehicleAge <= 3) {
                $asset_age = '0-3';
            } elseif ($vehicleAge <= 6) {
                $asset_age = '3-6';
            } else {
                $asset_age = '>6';
            }
        } else {
            if ($vehicleAge <= 3) {
                $asset_age = '0-3';
            } else {
                $asset_age = '>3';
            }
        }

        // Get result
        $result = $this->getCapitalAllowableResidualsTable()
            ->where('type', (string) $type)
            ->where('term', (string) $this->getResidualTerm())
            ->where('asset_age', (string) $asset_age)
            ->first();

        return ($result) ? $result->residual : 0;
    }

    private function getResidualAssetType()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle') {
            return 'Motor Vehicles';
        }

        if (in_array($this->input['sub_asset_type'], ['Office Equipment - Copiers, Printers, etc', 'Computer Hardware', 'POS Systems', 'Solar Equipment', 'Other - Not Listed'])) {
            return 'Secondary Assets';
        }

        return 'Primary Assets';
    }

    private function getResidualTerm()
    {
        // Get Term
        $term = $this->actual_term;

        if ($term > 48) {
            return '60';
        } elseif ($term > 36) {
            return '48';
        } elseif ($term > 24) {
            return '36';
        }

        return '24';
    }

    private function getActualTerm()
    {
        return min($this->getAdjustedAcceptableTermAsset(), $this->getTermBasedOnAssetType());
    }

    private function getTermBasedOnAssetType()
    {
        return $this->getRateChartNumber() == 5 ? 48 : 60;
    }

    private function getMaxAgeAtEOTAsset($type)
    {
        return 15;
    }

    private function getAdjustedAcceptableTermAsset()
    {
        $type = $this->getLenderAssetType();

        $toCompare[] = 0;

        if ((int) InputHelper::getRequestedAgeAtEOT($this->input) <= $this->getMaxAgeAtEOTAsset($type)) {
            $toCompare[] = $this->input['term_requested'];
        } else {
            $toCompare[] = (int) (
                InputHelper::getTermYears($this->input) - (
                    InputHelper::getRequestedAgeAtEOT($this->input) -
                    $this->getMaxAgeAtEOTAsset($type)
                )
            ) * 12;
        }

        return min(60, max($toCompare));
    }

    private function getGSTMinRegistrationStatus()
    {
        // GST reg > 0 or Blank (TODO: Chris to update formula)
        if (blank($this->input['gst_registered_term']) || $this->input['gst_registered_term'] > 0) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getLowDocLoans()
    {
        $lowDocRequested = $this->getLowDocRequested();
        $isResidentialOwner = $this->isResidentialOwner();
        $lowDocLoanSizeByChart = $this->getLowDocLoanSizeByChart();
        $abnMustBeGreaterThanTwoYrs = $this->getAbnMustBeGreaterThanTwoYrs();

        if ($lowDocRequested == 'Yes') {
            return ($isResidentialOwner && $lowDocLoanSizeByChart && $abnMustBeGreaterThanTwoYrs) ? 'Pass' : 'Fail';
        } else {
            return 'Pass';
        }
    }

    private function getLowDocRequested()
    {
        return ($this->input['business_income_verification_method'] == 'Full Documentation') ? 'No' : 'Yes';
    }

    private function getTertiaryAssets()
    {
        if ($this->getLenderAssetType() == 'Tertiary Assets'
            && $this->input['vehicle_condition'] !== 'New'
        ) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function isResidentialOwner()
    {
        return in_array($this->input['residential_status'], ['Mortgage', 'Own Outright'])
                    || $this->input['property_owner'] == 'Yes';
    }

    private function getLowDocLoanSizeByChart()
    {
        $asset_type = $this->getLenderAssetType();
        $naf = $this->getNAF();

        return ($asset_type == 'Motor Vehicles' && $naf < 100000) || $naf < 55000;
    }

    private function getAbnMustBeGreaterThanTwoYrs()
    {
        return ! ($this->input['abn_registered_term'] < 2);
    }

    // Leisure Asset Knockout
    private function getAssetTypeKnockOutStatus()
    {
        return ($this->input['asset_type'] == 'Leisure Goods') ? 'Fail' : 'Pass';
    }

    private function getLTVStatus()
    {
        if ($this->input['retail_value'] == 0) {
            return 'Pass';
        } elseif ($this->input['asset_type'] == 'Motor Vehicle') {
            if (
                (self::MAX_ALLOWABLE_LTV + 1) <= $this->getLTVApplicable()
            ) {
                return 'Fail';
            } else {
                return 'Pass';
            }
        } else {
            return 'Pass';
        }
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
        if ($this->actual_term < 24) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getCreditHistoryKnockOutStatus()
    {
        if ($this->input['credit_history'] == 'Unpaid Infringements') {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getLoanSizeKnockOutStatus()
    {
        return ($this->input['amount_required'] < 5000) ? 'Fail' : 'Pass';
    }

    private function getFullDocAbnStatus()
    {
        if ($this->input['business_income_verification_method'] == 'Full Documentation') {
            return ($this->input['abn_registered_term'] >= 2) ? 'Pass' : 'Fail';
        }

        return 'Pass';
    }

    private function getBankruptKnockoutStatus()
    {
        return ($this->input['previous_bankrupt'] == 'Yes') ? 'Fail' : 'Pass';
    }

    private function getRetailValue()
    {
        return (data_get($this->input, 'vehicle_condition') == 'New') ? data_get($this->input, 'dealer_retail') : data_get($this->input, 'retail_value');
    }

    private function getLTVApplicable()
    {
        $retailValue = (float) $this->getRetailValue();

        if ($retailValue == 0) {
            return 0;
        }

        return $this->naf / $retailValue;
    }

    private function getNAF()
    {
        return $this->input['amount_required'] +
            $this->actual_broker_fee +
            $this->total_actual_lender_fees;
    }

    private function getActualBrokerFee()
    {
        // $maximumBrokerFee = $this->getQuoteLenderVariableTable()
        //     ->where('variable_name', "Maximum Broker Fee")
        //     ->first()
        //     ->value;

        // if ( $this->input['requested_broker_fee'] === "" ) {
        // 	return $maximumBrokerFee;
        // }

        return (float) min(
            $this->input['requested_broker_fee'],
            $this->maximum_broker_fee
        );
    }

    private function getTotalActualFees()
    {
        $totalActualFee = 0;

        if (in_array($this->input['vendor_type'], ['Sale & Buy Back', 'Private Sale'])) {
            $totalActualFee = self::PRIVATE_CHATTEL_MORTGAGE + self::ppsr;
        } else {
            $totalActualFee = self::CHATTEL_MORTGAGE_LENDER_FEE + self::ppsr;
        }

        return $totalActualFee - $this->getActualBrokerFee();
    }

    private function getWritingRate()
    {
        $i = ($this->getLenderAssetType() != 'Tertiary Assets' && InputHelper::getVehicleAge($this->input) <= 7) ? 6 : 7;

        while ($i > 0) {
            $maxRateToCustomer = $this->getMaxRateToCustomer($i);

            if ($this->input['requested_writing_rate'] >= $maxRateToCustomer) {
                return $maxRateToCustomer;
            }
            $i--;
        }

        return $this->base_rate;
    }

    private function getMaxRateToCustomer($i)
    {
        $max_rate = (float) CommonHelper::rate(
            (int) $this->actual_term,
            (float) $this->getMaxEarnPayment($i),
            (float) $this->naf,
            (float) $this->getActualResidualAmount(), // must be negative
            CommonHelper::getPaymentTermsType($this->input['payment_terms'])
        ) * 12;

        return $max_rate;
    }

    private function getActualResidualAmount()
    {
        return min(
            $this->getMaxAllowableResidual(),
            $this->input['balloon_requested']
        );
    }

    private function getMaxEarnPayment($i)
    {
        $lenderAdd = (float) $this->getCapitalBrokerageLoadingTable()
            ->where('id', $i)
            ->first()
            ->lender_rate;
        $nper = ($this->base_rate + ($lenderAdd * 100));
        $maxEarnPayment = CommonHelper::pmt(
            $nper / 12,
            (float) $this->actual_term,
            (float) $this->getMaxEarnNAF($i),
            (float) $this->getActualResidualAmount(),
            CommonHelper::getPaymentTermsType($this->input['payment_terms'])
        );

        return abs($maxEarnPayment);
    }

    private function getMaxEarnNAF($i)
    {
        return $this->naf + $this->getMaxEarnNetOfGST($i);
    }

    private function getMaxEarnNetOfGST($i)
    {
        $brokerageLoading = (float) $this->getCapitalBrokerageLoadingTable()
            ->where('id', $i)
            ->first()
            ->earn_rate / 100;
        $maxEarn = $this->naf * $brokerageLoading;

        return $maxEarn;
    }

    private function getMaxEarnIncGST($i)
    {
        $brokerageLoading = (float) $this->getCapitalBrokerageLoadingTable()
            ->where('id', $i)
            ->first()
            ->earn_rate / 100;
        $maxEarn = $this->naf * $brokerageLoading;

        return $maxEarn * 1.1;
    }

    private function getMaximumRate()
    {
        $maxRateRow = ($this->getRateChartNumber() != 5 && InputHelper::getVehicleAge($this->input) < 8) ? 6 : 7;
        $maxRate = $this->getMaxRateToCustomer($maxRateRow);

        return $maxRate;
    }

    private function getBaseMaximumRate()
    {
        return $this->getBaseRate() + .5;
    }

    private function getBaseRate()
    {
        return $this->getBaseRateByCategory($this->getRateChartNumber()) + $this->getRateLoadings();
    }

    private function getRateChartNumber()
    {
        $asset_type = $this->getLenderAssetType();

        switch ($asset_type) {
            case 'Motor Vehicles':
                return 1;

            case 'Primary Assets New':
                return 2;

            case 'Primary Assets Small':
                return 3;

            case 'Secondary Assets':
                return ($this->getNAF() > 54999) ? 2 : 4;

            case 'Tertiary Assets':
                return ($this->getNAF() > 54999) ? 2 : 5;

            default:
                return 0;
        }
    }

    private function getRateLoadings()
    {
        $rate = 0.0;

        // Private Sale Sale / Hire back
        if (in_array($this->input['vendor_type'], ['Private Sale', 'Sale & Buy Back'])) {
            $rate += 0.5;
        }

        // Assets 5 or 6 years old - add 0.25%
        if (in_array(InputHelper::getVehicleAge($this->input), [5, 6])) {
            $rate += 0.25;
        }

        // Assets >6years old, Add 0.75%
        if (InputHelper::getVehicleAge($this->input) > 6) {
            $rate += 0.75;
        }

        return $rate;
    }

    private function getBaseRateByCategory($category)
    {
        $rate = 0;
        $amount_financed_from = 'n/a';

        if ($category == 1) {
            if ($this->input['amount_required'] <= 15000) {
                $category = 5;
            } else {
                if ($this->naf <= 35000) {
                    $amount_financed_from = '$15k - $35k';
                } elseif ($this->naf > 35000 && $this->naf <= 150000) {
                    $amount_financed_from = '>$35k - $150k';
                } elseif ($this->naf > 150000) {
                    $amount_financed_from = '>$150k';
                }
            }
        } else {
            if ($this->naf > 5000 && $this->naf <= 10000) {
                $amount_financed_from = '>$5k - $10k';
            } elseif ($this->naf > 10000 && $this->naf <= 20000) {
                $amount_financed_from = '>$10k - $20k';
            } elseif ($this->naf > 20000 && $this->naf <= 55000) {
                $amount_financed_from = '>$20k - $55k';
            } elseif ($this->naf > 55000 && $this->naf <= 150000) {
                $amount_financed_from = '>$55k - $150k';
            } elseif ($this->naf > 150000) {
                $amount_financed_from = '>$150k';
            }
        }

        $term = $this->getTermColumn($category);
        // Get Rate
        $rate = $this->getCapitalBaseRatesTable()
            ->where('category', (string) $category)
            ->where('amount_financed_from', (string) $amount_financed_from)
            ->where('term', (string) $term)
            ->first();

        if ($rate == null) {
            return 0;
        }

        return $rate->rate;
    }

    private function getTermColumn($category)
    {
        // term chart column
        if ($category == 5) {
            return 'new';
        }

        if (InputHelper::getVehicleAge($this->input) < 8) {
            return 'New to 7 yrs old';
        }

        return '> 7 years old';
    }

    private function getSupportingDocs()
    {
        return ['Please check with lender.'];
    }

    private function getAsPercentageA()
    {
        $variables = [];
        $naf = $this->getNaf();
        $nafBeforeFees = $this->input['amount_required'];

        $variables['max_brokerage_percent'] = 4;

        $variables['max_brokerage_dollar'] = ($variables['max_brokerage_percent'] / 100) * $naf;

        $variables['max_broker_percent_naf_fees'] = ($variables['max_brokerage_dollar'] * 100) / $nafBeforeFees;

        $variables['requested_percent_fees'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount') ? $this->input['brokerage_amount'] / $nafBeforeFees : 0) * 100;

        $variables['actual'] = min($variables['max_broker_percent_naf_fees'], $variables['requested_percent_fees']);

        $variables['brokerage'] = ($variables['actual'] / 100) * $nafBeforeFees;

        $variables['actual_percent_naf'] = ($variables['brokerage'] * 100) / $naf;

        $variables['rate_addon'] = ($variables['actual_percent_naf'] > 3) ? .5 : 0;

        return $variables;
    }

    private function getAsPercentageB()
    {
        $variables = [];
        $percentage = $this->getAsPercentageA();
        $baseRate = $this->getBaseRate();
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = CommonHelper::getPaymentTermsType($this->input['payment_terms']);
        $naf = $this->getNaf();

        $variables['lender_rate'] = $baseRate + $percentage['rate_addon'];

        $variables['naf_inc_brokerage'] = $percentage['brokerage'] + $naf;

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = round(CommonHelper::rate($actualTerm, $variables['payment'], $naf, $residualAmount, $paymentTerms) * 12, 2);

        return $variables;
    }
}
