<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ANZOtherWheels
{
    const PPSR = 6;

    const MAXIMUM_BROKER_FEE = 0;

    protected $model;

    protected $name = 'ANZ Other Wheels';

    protected $naf;

    protected $base_rate;

    protected $maximum_rate;

    protected $writing_rate;

    protected $actual_term;

    protected $residual_amount;

    protected $actual_broker_fee;

    protected $monthly_account_fee;

    protected $total_actual_lender_fees;

    public function __construct(protected $input)
    {
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->model = QuoteLender::where('name', $this->name)->first();

        if (! Cache::has('ANZOtherWheelsBaseRatesTable')) {
            Cache::put(
                'ANZOtherWheelsBaseRatesTable',
                DB::connection('quotes')->table('anz_other_wheels_base_rates')->get(),
                120
            );
        }

        if (! Cache::has('ANZOtherWheelsAllowableResidualsTable')) {
            Cache::put(
                'ANZOtherWheelsAllowableResidualsTable',
                DB::connection('quotes')->table('anz_other_wheels_allowable_residuals')->get(),
                120
            );
        }

        if (! Cache::has('ANZOtherWheelsBrokerageLoadingTable')) {
            Cache::put(
                'ANZOtherWheelsBrokerageLoadingTable',
                DB::connection('quotes')->table('anz_other_wheels_brokerage_loading')->get(),
                120
            );
        }

        if (! Cache::has('AnzOtherWheelsQuoteLenderVariableTable')) {
            Cache::put('AnzOtherWheelsQuoteLenderVariableTable', DB::connection('quotes')->table('quote_lender_variables')->where('quote_lender_id', $this->model->id)->get(), 120);
        }
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getAnzOtherWheelsBaseRatesTable()
    {
        return collect(Cache::get('ANZOtherWheelsBaseRatesTable', function () {
            DB::connection('quotes')->table('anz_other_wheels_base_rates')->get();
        }));
    }

    public function getAnzOtherWheelsAllowableResidualsTable()
    {
        return collect(Cache::get('ANZOtherWheelsAllowableResidualsTable', function () {
            DB::connection('quotes')->table('anz_other_wheels_allowable_residuals')->get();
        }));
    }

    public function getAnzOtherWheelsBrokerageLoadingTable()
    {
        return collect(Cache::get('ANZOtherWheelsBrokerageLoadingTable', function () {
            DB::connection('quotes')->table('anz_other_wheels_brokerage_loading')->get();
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

        if (! in_array('Fail', $this->getKnockOuts())) {
            $output['quotable'] = 'Yes';
            $this->calculateVariables();
        } else {
            return $output;
        }

        // Actual Payment
        $output['actual_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->getCustomerRate(),
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->writing_rate, 'actual'),
            'Commission Inc GST' => $this->getCommissionIncGST('actual'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => $this->monthly_account_fee,
            'Risk Fee' => 0,
            'PPSR Fee' => self::PPSR,
        ];

        // Base Rate Payment
        $output['base_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->base_rate,
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->base_rate, 'base'),
            'Commission Inc GST' => $this->getCommissionIncGST('base'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => $this->monthly_account_fee,
        ];

        // Max Rate Payment
        $output['max_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => $this->maximum_rate,
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->maximum_rate, 'max'),
            'Commission Inc GST' => $this->getCommissionIncGST('maximum'),
            'Bank Fees' => $this->total_actual_lender_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => $this->monthly_account_fee,
        ];
        $output['variables'] = [
            'ppsr' => self::PPSR,
            'monthly_account_fee' => $this->monthly_account_fee,
            'setup_risk_fee' => $this->total_actual_lender_fees - self::PPSR,
        ];

        // dd($output);
        return $output;
    }

    public function getKnockOuts()
    {
        $knockOuts['Lite Doc'] = $this->getLiteDocKnockOutStatus();
        $knockOuts['Credit History'] = $this->getCreditHistoryKnockOutStatus();
        $knockOuts['Employment'] = $this->getEmploymentKnockOutStatus();
        $knockOuts['Loan Size'] = $this->getLoanSizeKnockOutStatus();
        $knockOuts['Asset Type'] = $this->getAssetTypeKnockOutStatus();
        $knockOuts['Loan Type'] = $this->getLoanProductKnockOutStatus();
        $knockOuts['Self Dec'] = $this->getSelfDecKnockOutStatus();
        $knockOuts['Loan Term'] = $this->getLoanTermKnockoutStatus();

        return $knockOuts;
    }

    private function getQuoteLenderVariableTable()
    {
        return collect(Cache::get('AnzOtherWheelsQuoteLenderVariableTable', function () {
            DB::connection('quotes')->table('quote_lender_variable')->where('quote_lender_id', $this->model->id)->get();
        }));
    }

    private function calculateForKnockouts()
    {
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->total_actual_lender_fees = $this->getTotalActualFees();
        $this->naf = $this->getNAF();
    }

    private function calculateVariables()  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->actual_term = $this->getActualTerm();
        $this->base_rate = $this->getBaseRate();
        $this->residual_amount = $this->getResidualAmount();
        $this->monthly_account_fee = $this->getAccountFee();
        $this->writing_rate = $this->getWritingRate();
        $this->maximum_rate = $this->getMaximumRate();
    }

    private function getCommissionIncGST($type)
    {
        if ($type == 'maximum') {
            return $this->getMaxEarnIncGST($this->getLastIdOfBrokerageLoading() - 1);
        } elseif ($type == 'actual') {
            return (! InputHelper::checkInputValue($this->input, 'requested_writing_rate'))
                ? $this->getAsPercentageA()['actual']
                : $this->getActualBrokerageIncGST();
        }

        return $this->getMaxEarnIncGST(1);
    }

    private function getActualBrokerageIncGST()
    {
        $brokerageLoading = $this->getBrokerageLoadingArray();
        $row = (string) round($this->writing_rate, 4);

        if (isset($brokerageLoading[$row])) {
            return $brokerageLoading[$row]['max_earn_inc_gst'];
        } else {
            return 0;
        }
    }

    private function getBrokerageLoadingArray()
    {
        $brokerageLoading = [];

        for ($i = 1; $i < $this->getLastIdOfBrokerageLoading() + 1; $i++) {
            $ref = (string) round($this->getMaxRateToCustomer($i), 4);
            $brokerageLoading[$ref]['max_earn_inc_gst'] = $this->getMaxEarnIncGST($i);
        }

        return $brokerageLoading;
    }

    private function getMonthlyPayment($rate, $type)
    {
        if ($type == 'actual') {
            if (! InputHelper::checkInputValue($this->input, 'requested_writing_rate')) {
                return $this->getAsPercentageB()['payment'];
            }
        }

        $nper = $this->actual_term;
        $pv = $this->naf;
        $fv = ($this->residual_amount) ? $this->residual_amount : 0;
        $fee = $this->monthly_account_fee;

        return (float) CommonHelper::pmt((float) $rate / 12, $nper, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms']));
    }

    private function getResidualAmount()
    {
        $max_allowed_residual = $this->getMaxAllowableResidual();

        if ($max_allowed_residual == null) {
            return null;
        }
        $residualAmount = min(
            (float) $this->input['balloon_requested'],
            (float) $max_allowed_residual
        );

        return $residualAmount;
    }

    private function getMaxAllowableResidual()
    {
        return $this->getResidualAllowedPercentage() * $this->input['amount_required'];
    }

    private function getResidualAllowedPercentage()
    {
        // Get Age
        $age = null;

        if (InputHelper::getVehicleAge($this->input) <= 3) {
            $age = 'New to <= 3 years';
        } elseif (InputHelper::getVehicleAge($this->input) <= 7) {
            $age = '> 3 years to <= 7 years';
        }

        if (
            $this->input['asset_type'] == 'Leisure Goods' ||
            $age == null
        ) {
            return 0;
        }

        // Get Term
        $term = $this->actual_term;

        if ($term > 60) {
            $term = '>60';
        }

        // Get result
        return $this->getAnzOtherWheelsAllowableResidualsTable()
            ->where('age', (string) $age)
            ->where('term', (string) $term)
            ->value('residual') ?: 0;
    }

    private function getActualTerm()
    {
        return min($this->input['term_requested'], $this->getTermAdjusted());
    }

    private function getTermAdjusted()
    {
        $termRequested = $this->input['term_requested'];
        $vehicleAge = InputHelper::getVehicleAge($this->input);

        if (! $this->isLiteDoc()) {
            return ($termRequested > 60) ? 60 : $termRequested;
        } else {
            if ($vehicleAge < 4) {
                return 60;
            } elseif ($vehicleAge == 4) {
                return 48;
            } elseif ($vehicleAge == 5) {
                return 36;
            } elseif ($vehicleAge == 6) {
                return 24;
            } elseif ($vehicleAge == 7) {
                return 12;
            } elseif ($vehicleAge > 7) {
                return 0;
            }
        }
    }

    private function getSelfDecKnockOutStatus()
    {
        return ($this->input['business_income_verification_method'] == 'Self Declaration') ? 'Fail' : 'Pass';
    }

    private function getSelfDecStreamline()
    {
        $result['Max NAF $150K'] = $this->getMaxNafStreamline();
        $result['Must be a Property owner?'] = $this->getPropertyOwnerStreamline();
        $result['Dealer and sale and buy back only'] = $this->getDealerPrivateSaleStreamline();
        $result['Asset Type Knockouts'] = $this->getMotorVehicleStreamline();
        $result['GST must beover 12 month'] = $this->getGSTStreamline();
        $result['Neg Equity must be below 20%'] = $this->getNegEquityStreamline();

        return (in_array('Fail', $result)) ? 'Fail' : 'Pass';
    }

    private function isLiteDoc()
    {
        return $this->input['business_income_verification_method'] == 'Lite Documentation';
    }

    private function getLoanTermKnockoutStatus()
    {
        return ($this->getActualTerm() == 0) ? 'Fail' : 'Pass';
    }

    private function getLiteDocKnockOutStatus()
    {
        return $this->isLiteDoc()
            ? $this->getSelfDecStreamline()
            : 'Pass';
    }

    private function getMaxNafStreamline()
    {
        $naf = $this->getNAF();

        return ($naf <= 500000) ? 'Pass' : 'Fail';
    }

    private function getPropertyOwnerStreamline()
    {
        return (in_array($this->input['residential_status'], ['Own Outright', 'Mortgage']) || $this->input['property_owner']) ? 'Pass' : 'Fail';
    }

    private function getDealerPrivateSaleStreamline()
    {
        return ($this->input['vendor_type'] == 'Dealer' || $this->input['vendor_type'] == 'Sale & Buyback') ? 'Pass' : 'Fail';
    }

    private function getMotorVehicleStreamline()
    {
        if (in_array($this->input['sub_asset_type'], [
            'Trail Bike - Unregistered',
            'Boat - Moared',
            'Jetski',
            'Other Leisure',
            'Motorbike - Road Registered',
            'Motorhome',
            'POS Systems',
            'Medical Equipment',
            'Computer Hardware',
            'Solar Equipment',
            'Office Equipment - Copiers, Printers, etc',
            'Other - Not Listed',
        ])
         || $this->input['asset_type'] == 'Motor Vehicle'
        ) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getGSTStreamline()
    {
        return ($this->input['gst_registered_term'] >= 1) ? 'Pass' : 'Fail';
    }

    private function getNegEquityStreamline()
    {
        // Negative equity only applies when purchasing something and trading a car
        // with finance. This isn't something you do unless buying from a dealer.
        if ($this->input['vendor_type'] !== 'Dealer') {
            return 'Pass';
        }

        if ($this->input['payout_amount'] > 0) {
            $negEquity = ($this->input['payout_amount'] - $this->input['trade_in_amount'] - $this->input['deposit']) / $this->input['vehicle_purchase_price'];

            return ($negEquity > 0.2) ? 'Fail' : 'Pass';
        }

        return 'Pass';
    }

    private function getLoanProductKnockOutStatus()
    {
        if ($this->input['loan_product'] === 'Commercial Asset') {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getCreditHistoryKnockOutStatus()
    {
        if ($this->input['credit_history'] == 'Unpaid Infringements') {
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
            $this->input['term_current_employment'] == ''
        ) {
            return 'Pass';
        }
        $threshold = [
            'Full Time' => 3,
            'Part Time' => 6,
            'Casual' => 12,
        ];

        return $this->getEmploymentRequirementsStatus($threshold[$this->input['employment_type']] ?? null);
    }

    private function getLoanSizeKnockOutStatus()
    {
        if ($this->naf < 10000) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getAssetTypeKnockOutStatus()
    {
        if ($this->input['asset_type'] === 'Motor Vehicle' ||
                ($this->input['sub_asset_type'] === 'Trail Bike - Unregistered' && $this->input['loan_product'] === 'Consumer Asset') ||
                $this->input['sub_asset_type'] === 'Boat - Trailered' ||
                $this->input['sub_asset_type'] === 'Boat - Moared' ||
                $this->input['sub_asset_type'] === 'Jetski' ||
                $this->input['asset_type'] == 'Agricultural Machinery') {
            return 'Fail';
        }

        // if ($this->input['asset_type'] === "Motor Vehicle" && $this->input['asset_type'] === "Agricultural Machinery") {
        // 	return 'Fail';
        // }
        // 		if (($this->input['sub_asset_type'] === "Trail Bike - Unregistered"  && $this->input['loan_product'] === "Consumer Asset") &&
        // 		($this->input['sub_asset_type'] === "Boat - Trailered" &&  $this->input['sub_asset_type'] === "Boat - Moared" &&  $this->input['sub_asset_type'] === "Jetski" && $this->input['asset_type'] == "Agricultural Machinery" ))
        // 		{
        // 	return 'Fail';
        // }
        return 'Pass';
    }

    private function getEmploymentRequirementsStatus(?int $threshold)
    {
        $threshold ??= 0;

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
            $this->actual_broker_fee +
            $this->total_actual_lender_fees;
    }

    private function getActualBrokerFee()
    {
        return min(self::MAXIMUM_BROKER_FEE, $this->input['requested_broker_fee']);
    }

    private function getTotalActualFees()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return $this->getQuoteLenderVariableTable()
                ->where('variable_name', 'Consumer Lender Fee')
                ->first()?->value + self::PPSR;
        }

        if ($this->input['loan_product'] == 'Commercial Asset') {
            return $this->getQuoteLenderVariableTable()
                ->where('variable_name', 'Commercial Lender Fee')
                ->first()?->value + self::PPSR;
        }
    }

    private function getWritingRate()
    {
        $i = $this->getLastIdOfBrokerageLoading() - 1;

        while ($i > 0) {
            $maxRateToCustomer = $this->getMaxRateToCustomer($i);

            if ($this->input['requested_writing_rate'] >= $maxRateToCustomer) {
                return $maxRateToCustomer;
            }
            $i--;
        }

        return $this->base_rate;
    }

    private function getLastIdOfBrokerageLoading()
    {
        return $this->getAnzOtherWheelsBrokerageLoadingTable()->sortByDesc('id')->first()?->id;
    }

    private function getMaxRateToCustomer($i)
    {
        $max_rate = (float) CommonHelper::rate(
            (int) $this->actual_term,
            (float) $this->getMaxEarnPayment($i),
            (float) $this->naf,
            (float) $this->residual_amount, // must be negative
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
        $lenderAdd = (float) $this->getAnzOtherWheelsBrokerageLoadingTable()
            ->where('id', $i)
            ->value('lender_add') ?: 0;
        $nper = ((float) $this->base_rate + $lenderAdd);

        $maxEarnPayment = CommonHelper::pmt(
            $nper / 12,
            (float) $this->actual_term,
            (float) $this->getMaxEarnNAF()[$i],
            (float) $this->residual_amount,
            CommonHelper::getPaymentTermsType($this->input['payment_terms'])
        );

        return abs($maxEarnPayment);
    }

    private function getMaxEarnNAF()
    {
        $arr = [];

        foreach ($this->getMaxEarnNafRate() as $key => $value) {
            $maxEarnGst = $this->getMaxEarnIncGST($key + 1);
            array_push($arr, $this->naf + ($maxEarnGst - ($maxEarnGst / 11 * $value)));
        }

        array_unshift($arr, '');

        return $arr;
    }

    private function getMaxEarnNafRate()
    {
        return [
            .75,
            .96,
            .91,
            .865,
            .815,
            .765,
            .2,
            .671,
            .638,
            .75,
        ];
    }

    private function getMaxEarnIncGST($i)
    {
        $brokerageLoading = (float) ($this->getAnzOtherWheelsBrokerageLoadingTable()
            ->where('id', $i)
            ->value('rate') ?: 0) / 100;

        $maxEarn = $this->naf * $brokerageLoading;

        return $maxEarn;
    }

    private function getMaximumRate()
    {
        // We'll need to update this based on the appropriate tool in the future.
        return $this->getMaxRateToCustomer($this->getLastIdOfBrokerageLoading() - 1);
    }

    private function getBaseRate()
    {
        if (in_array($this->input['asset_type'], ['Heavy Vehicles', 'Agricultural Machinery', 'Yellow Goods'])) {
            return $this->getTruckBaseRate();
        } elseif ($this->input['asset_type'] == 'Leisure Goods') {
            return $this->getBaseRateByCategory('Leisure');
        } elseif ($this->input['asset_type'] == 'Other Equipment') {
            return $this->getBaseRateByCategory('Equipment');
        } else {
            return 'N/A';
        }
    }

    private function getTruckBaseRate()
    {
        $category = 'Truck';
        $NAF = $this->naf;
        $vehicleAge = (int) InputHelper::getVehicleAge($this->input);

        // Set Amount financed To & From
        if ($NAF < 9999.99) {
            return null;
        } elseif ($NAF < 20000) {
            $amount_financed_from = '10000';
            $amount_financed_to = '19999';
        } elseif ($NAF < 60000) {
            $amount_financed_from = '20000';
            $amount_financed_to = '59999';
        } elseif ($NAF < 100000) {
            $amount_financed_from = '60000';
            $amount_financed_to = '99999';
        } elseif ($NAF < 150000) {
            $amount_financed_from = '100000';
            $amount_financed_to = '149999';
        } else {
            $amount_financed_from = '150000';
            $amount_financed_to = 'plus';
        }

        // Set Age
        $age = $this->getAgeForBaseRate($category);

        // get rate
        return (float) $this->getAnzOtherWheelsBaseRatesTable()
            ->where('category', (string) $category)
            ->where('amount_financed_to', (string) $amount_financed_to)
            ->where('amount_financed_from', (string) $amount_financed_from)
            ->where('age', (string) $age)
            ->value('rate');
    }

    private function getAgeForBaseRate($category)
    {
        $vehicleAge = (int) InputHelper::getVehicleAge($this->input);

        // Truck
        if ($category == 'Truck') {
            if ($vehicleAge <= 3) {
                return 'New to 3 Years Old';
            } elseif ($vehicleAge <= 8) {
                return '4 - 8 Years Old';
            } else {
                return 'Over 8 Years Old';
            }
        }

        // Equipment
        if ($category == 'Equipment') {
            if ($this->input['vehicle_condition'] === 'New') {
                return 'New';
            }

            if ($vehicleAge <= 5) {
                return 'Up to 5 Years Old';
            }

            return 'Over 5 Years Old';
        }

        // Leisure
        if ($category == 'Leisure') {
            if ($vehicleAge <= 1) {
                return 'New to 1 Year Old';
            }

            if ($vehicleAge <= 5) {
                return '2 to 5 Years Old';
            }

            return 'Over 5 Years Old';
        }
    }

    private function getBaseRateByCategory($category)
    {
        $NAF = $this->naf;

        // Set Amount financed To & From
        if ($NAF < 9999.99) {
            return null;
        } elseif ($NAF < 20000) {
            $amount_financed_from = '10000';
            $amount_financed_to = '19999';
        } elseif ($NAF < 60000) {
            $amount_financed_from = '20000';
            $amount_financed_to = '59999';
        } else {
            $amount_financed_from = '60000';
            $amount_financed_to = 'plus';
        }

        // Set Age
        $age = $this->getAgeForBaseRate($category);

        // Get Rate
        return (float) $this->getAnzOtherWheelsBaseRatesTable()
            ->where('category', (string) $category)
            ->where('amount_financed_to', (string) $amount_financed_to)
            ->where('amount_financed_from', (string) $amount_financed_from)
            ->where('age', (string) $age)
            ->value('rate');
    }

    private function getSupportingDocs()
    {
        return ['Please check with lender.'];
    }

    private function getAccountFee()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return $this->getQuoteLenderVariableTable()
                ->where('variable_name', 'Monthly Account Fee')
                ->value('value') ?: 0;
        }

        return 0;
    }

    private function getAsPercentageA()
    {
        $variables = [];

        $variables['max_brokerage_naf_gst'] = (3.5 * $this->naf) / 100;

        $variables['requested'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] : 0;

        $variables['actual'] = min($variables['max_brokerage_naf_gst'], $variables['requested']) * 1.1;

        $variables['actual_naf'] = $variables['actual'] / $this->naf;

        $variables['brokerage_discount'] = $this->getBrokerageDiscount($variables['actual_naf'] * 100);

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
        $actualResidual = $this->getActualResidualAmount();
        $paymentTerms = CommonHelper::getPaymentTermsType($this->input['payment_terms']);

        $variables['lender_rate'] = $baseRate;

        $variables['naf_inc_brokerage'] = $this->naf + ($percentageA['actual'] - ($percentageA['actual'] / 11 * $percentageA['brokerage_discount']));

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $this->actual_term, $variables['naf_inc_brokerage'], $actualResidual, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($this->actual_term, $variables['payment'], $this->naf, $actualResidual, $paymentTerms) * 12;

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
