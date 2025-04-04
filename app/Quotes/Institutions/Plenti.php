<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Plenti
{
    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 9.9;

    const RATE_LOADINGS = [
        '7 year term' => .50,
        'Caravan (non asset backed)' => .75,
        'MotorBike' => 1.0,
        'Asset Age at EOT over 15 years' => 2.0,
        'Electric Vehicle Disount' => -.50,
    ];

    public static $commercial_lender_fee = 395;

    public static $min_allowable_term = 36;

    // static $maximum_broker_fee = 2500;
    // static $maximum_allowable_residual = 0;
    public static $applicable_commission_scale = 100; // percentage

    public static $max_allowable_term_tier_3 = 60;

    protected $model;

    protected $name = 'Plenti';

    protected $naf;

    protected $base_rate;

    protected $vehicle_age;

    protected $ltv_applicable;

    protected $maximum_rate;

    protected $writing_rate;

    protected $actual_term;

    protected $residual_amount;

    protected $actual_broker_fee;

    protected $max_allowable_ltv;

    protected $credit_score_range;

    protected $applicable_tier;

    protected $total_actual_fees;

    protected $maximum_broker_fee;

    protected $max_allowable_term;

    protected $rate_loadings;

    protected $lender_fee;

    protected $residential_status_tier;

    protected $commercialTier;

    protected $earn_rate_index;

    protected $earn_rates;

    protected $chart_rate;

    protected $requested_writing_rate;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        if (! Cache::has('PlentiBaseRatesTable')) {
            Cache::put(
                'PlentiBaseRatesTable', DB::connection('quotes')->table('plenti_base_rates')->get(), 120
            );
        }
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getPlentiBaseRatesTable()
    {
        return collect(Cache::get('PlentiBaseRatesTable', function () {
            DB::connection('quotes')->table('plenti_base_rates')->get();
        }));
    }

    public function getOutput()
    {
        $this->input['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? $this->input['customer_discount_rate'] : 0;
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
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

        $this->lender_fee = $this->getLenderFee();
        $this->maximum_broker_fee = $this->getMaxBrokerFee();
        $this->actual_broker_fee = $this->getActualBrokerFee();
        $this->total_actual_fees = $this->getTotalActualFees();
        $this->naf = $this->getNAF();
        $this->vehicle_age = InputHelper::getVehicleAge($input);
        $this->max_allowable_term = $this->getMaxAllowableTerm();
        $this->credit_score_range = $this->input['credit_score_range'];
        $this->applicable_tier = $this->getApplicableTier();
        $this->max_allowable_ltv = $this->getMaxAllowableLtv();
        $this->actual_term = $this->getActualTerm();
        $this->residual_amount = $this->getResidualAmount();

        // * Commercial Rate
        $this->commercialTier = $this->getCommercialTier();

        // Quotable?
        $output['quotable'] = 'No';
        $knockOuts = $this->getKnockOuts();

        // dd($knockOuts);

        if (! in_array('Fail', $knockOuts)) {
            $output['quotable'] = 'Yes';
            $this->calculateVariables();
        } else {
            return $output;
        }

        $actualRates = $this->getActualRates();
        // Actual Payment
        $output['actual_payment'] = [
            'Base Rate' => $actualRates['base-rate'],
            'Customer Rate' => $actualRates['customer-rate'],
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($actualRates['base-rate'], 'actual'),
            'Commission Inc GST' => $this->getCommissionIncGst($actualRates['customer-rate'], 'actual'),
            'Bank Fees' => $this->total_actual_fees,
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
            'Monthly Payment' => $this->getMonthlyPayment($this->base_rate, 'base'),
            'Commission Inc GST' => $this->getCommissionIncGst($this->base_rate, 'base'),
            'Bank Fees' => $this->total_actual_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        // Max Rate Payment
        $output['max_rate_payment'] = [
            'Base Rate' => $this->base_rate,
            'Customer Rate' => round($this->maximum_rate, 2),
            'Term in Months' => $this->actual_term,
            'Monthly Payment' => $this->getMonthlyPayment($this->maximum_rate, 'max'),
            'Commission Inc GST' => $this->getCommissionIncGst($this->maximum_rate, 'max'),
            'Bank Fees' => $this->total_actual_fees,
            'Broker Fee' => $this->actual_broker_fee,
            'NAF' => $this->naf,
            'Balloon' => $this->residual_amount,
            'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
        ];

        // Max Rate Payment
        $output['comparison_rate'] = [
            'Customer Rate' => round($this->getComparisonRate(), 2),
        ];

        $output['variables'] = [
            'ppsr' => self::PPSR,
            'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
            'setup_risk_fee' => $this->total_actual_fees - self::PPSR,
        ];

        // dd($knockOuts, $output);
        return $output;
    }

    public function getKnockOuts()
    {
        $knockOuts['Term'] = $this->getTermKnockOutStatus();
        $knockOuts['Credit History'] = $this->getCreditHistoryKnockOutStatus();
        $knockOuts['Employment'] = $this->getEmploymentKnockOutStatus();
        $knockOuts['LTV'] = $this->getLTVKnockOutStatus();
        $knockOuts['Previous Bankrupt'] = $this->getPreviousBankruptKnockoutStatus();
        $knockOuts['Asset Type'] = $this->getAssetTypeKnockOutStatus();
        $knockOuts['Asset Broker'] = $this->getAssetBrokerKnockOutStatus();
        $knockOuts['Loan Product'] = $this->getLoanProductKnockOutStatus();
        $knockOuts['Max Loan Size'] = $this->getMaxLoanSizeKnockOutStatus();
        $knockOuts['Min Loan Size'] = $this->getMinLoanSizeKnockOutStatus();
        $knockOuts['Buy Back'] = $this->getBuybackKnockoutStatus();
        // $knockOuts['Caravan Age'] = $this->getCaravanAgeKnockoutStatus();
        $knockOuts['Tier 3 Fails'] = $this->getTier3KnockoutStatus();
        $knockOuts['Tier'] = $this->getTierKnockoutStatus();
        $knockOuts['Max Loan Size Property Owner'] = $this->getMaxLoanSizePropertyOwnerKnockOutStatus();

        // * New Knockouts
        $knockOuts['Client Age'] = $this->getClientAgeKnockoutStatus();
        $knockOuts['Commercial - Loan Amount'] = $this->getLoanAmountKnockoutStatus();
        $knockOuts['Commercial ABN Term Knockout'] = $this->getABNTermKnockoutStatus();
        $knockOuts['Commercial - Asset Type'] = $this->getCommAssetTypeKnockoutStatus();
        $knockOuts['Commercial Credit Score'] = $this->getCommCreditScoreKnockoutStatus();
        $knockOuts['Commercial Non Property Owner Min 20% Deposit'] = $this->getCommNonPropertyKnockoutStatus();
        $knockOuts['Commercial Asset Age - Max 12 years'] = $this->getCommVehicleAgeStatus();
        $knockOuts['Term Knockout - Commercial'] = $this->getCommTermKnockout();
        $knockOuts['Vehicle Age'] = $this->getVehicleAgeKnockout();
        $knockOuts['Negative Equity'] = $this->getNegativeEquityKnockoutStatus();

        return $knockOuts;
    }

    public function getCommVehicleAgeStatus()
    {
        return ($this->input['loan_product'] == 'Commercial Asset' && $this->vehicle_age > 12) ? 'Fail' : 'Pass';
    }

    public function getCommTermKnockout()
    {
        return ($this->input['loan_product'] == 'Commercial Asset' && $this->getCommercialMaxAllowableTerm() < 36) ? 'Fail' : 'Pass';
    }

    public function getConsumerMaxAllowableLtv()
    {
        return $this->getMaxAllowableLtvChart();
    }

    // L37
    public function getVehicleAgeAtEOT()
    {
        return $this->vehicle_age + ($this->getActualTerm() / 12);
    }

    public function getMaxAllowableTerm()
    {
        return min($this->getMaxAllowableTermYearOfVehicle(), $this->getMaxAllowableTermRules());
    }

    public function getMaxAllowableTermYearOfVehicle()
    {
        if ($this->vehicle_age <= 8) {
            return 84;
        } elseif ($this->vehicle_age == 9) {
            return 72;
        } elseif ($this->vehicle_age <= 15) {
            return 60;
        } elseif ($this->vehicle_age <= 16) {
            return 48;
        } elseif ($this->vehicle_age <= 17) {
            return 36;
        }

        return 0;
    }

    public function getMaxAllowableTermRules()
    {
        $rateLoadings = $this->dependentRateLoadings();

        if (($rateLoadings['LVR over 115% and Credit score under 600'] == 2)
            || ($rateLoadings['LVR over 115% for Tier 3'] == 2)
            || ($rateLoadings['LVR over 140% for Dealer Sales for tier 1 and 2'] == 1)
            || ($rateLoadings['LVR over 130% for Private Sales for tier 1 and 2'] == 1)
        ) {
            return 60;
        }

        return 84;
    }

    public function dependentRateLoadings()
    {
        $rate = [];

        // LVR over 115% and Credit score under 600
        $rate['LVR over 115% and Credit score under 600'] = 0;

        if ($this->credit_score_range < 600 && $this->credit_score_range > 1 && $this->getLTV() > 1.15) {
            $rate['LVR over 115% and Credit score under 600'] = 2;
        }

        // LVR over 115% for Tier 3
        $rate['LVR over 115% for Tier 3'] = 0;

        if ($this->getApplicableTier() == 3 && $this->getLTV() > 1.15) {
            $rate['LVR over 115% for Tier 3'] = 2;
        }

        // LVR over 140% for Dealer Sales for tier 1 and 2
        $rate['LVR over 140% for Dealer Sales for tier 1 and 2'] = 0;

        if ($this->getApplicableTier() != 3 && $this->input['vendor_type'] == 'Dealer' && $this->getLTV() > 1.40) {
            $rate['LVR over 140% for Dealer Sales for tier 1 and 2'] = 1;
        }

        // LVR over 130% for Private Sales for tier 1 and 2
        $rate['LVR over 130% for Private Sales for tier 1 and 2'] = 0;

        if ($this->getApplicableTier() != 3 && $this->input['vendor_type'] == 'Private Sale' && $this->getLTV() > 1.30) {
            $rate['LVR over 130% for Private Sales for tier 1 and 2'] = 1;
        }

        return $rate;
    }

    public function getRateLoadings(): array
    {
        return collect([
            '7 year term' => $this->sevenYearTermRateAddOn(),
            'Caravan (non asset backed)' => $this->caravanRateAddOn(),
            'MotorBike' => $this->motorbikeRateAddOn(),
            'Asset Age at EOT over 15 years' => $this->assetAgeEOTRateAddOn(),
            'Electric Vehicle Disount' => $this->electricVehicleRateAddOn(),
        ])->merge($this->dependentRateLoadings())->toArray();
    }

    public function sevenYearTermRateAddOn(): float
    {
        return $this->actual_term > 60 ? self::RATE_LOADINGS['7 year term'] : 0.0;
    }

    public function caravanRateAddOn(): float
    {
        if ($this->actual_term < 60) {
            return 0.0;
        }

        if ($this->isPropertyOwner() === false) {
            return 0.0;
        }

        return $this->getAssetType() === 'Caravan' ? self::RATE_LOADINGS['Caravan (non asset backed)'] : 0.0;
    }

    public function motorbikeRateAddOn(): float
    {
        return $this->getAssetType() === 'Caravan' ? self::RATE_LOADINGS['MotorBike'] : 0.0;
    }

    public function assetAgeEOTRateAddOn(): float
    {
        return $this->getVehicleAgeAtEOT() > 15 ? self::RATE_LOADINGS['Asset Age at EOT over 15 years'] : 0.0;
    }

    public function electricVehicleRateAddOn(): float
    {
        return $this->input['electric_vehicle'] === 'Full Electric' ? self::RATE_LOADINGS['Electric Vehicle Disount'] : 0.0;
    }

    private function getActualRates()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            $baseRate = $this->base_rate;
            $customerRate = $this->writing_rate;
        } else {
            $asDollar = $this->getAsDollarFigureOrPercentageB();

            $baseRate = (InputHelper::checkInputValue($this->input, 'requested_writing_rate'))
                ? $this->getLenderRate()
                : $asDollar['lender_rate'];

            $customerRate = (InputHelper::checkInputValue($this->input, 'requested_writing_rate'))
                ? $this->getCommercialWritingRate()
                : $asDollar['customer_rate'];
        }

        return [
            'base-rate' => $baseRate,
            'customer-rate' => $customerRate,
        ];
    }

    private function getLenderRate()
    {
        $writingRate = $this->getCommercialWritingRate();
        $key = array_search($writingRate, $this->getEarnRates());

        if (isset($this->rates()[$key])) {
            return $this->base_rate + $this->rates()[$key];
        }

        return $this->base_rate;
    }

    /*
        Formula: =MIN(MAX(990,(L43*0.08)),3000)
    */
    private function getMaxBrokerFee()
    {
        // =IF(Inputs!C3="Commercial Asset",H110,MIN(MAX(990,(L43*0.08)),3000))

        if ($this->input['loan_product'] == 'Commercial Asset') {
            return $this->getCommercialMaxBrokerage();
        }

        return min(5000, max(990, ($this->input['amount_required'] * 0.08)));
    }

    // 0936-691-9048
    private function calculateVariables()  // calculate and save these variables instead of calling the function everytime on the fly
    {
        $this->rate_loadings = $this->getRateLoadings();
        $this->base_rate = $this->getActualBaseRate();
        $this->earn_rates = $this->getEarnRates();
        $this->writing_rate = $this->getWritingRate();
        $this->chart_rate = $this->getChartRate();
        $this->maximum_rate = $this->getMaximumRate();
        $this->requested_writing_rate = $this->getRequestedRate();
    }

    private function getCreditScoreRange()
    {
        // =IF(Q19>749,1,IF(OR(AND(Q19>599,Q19<750),Q19=0),2,IF(AND(Q19>524,Q19<600),3,10)))
        if ($this->credit_score_range > 749) {
            return 1;
        } elseif (($this->credit_score_range > 599 && $this->credit_score_range < 750) || $this->credit_score_range == 0 || empty($this->credit_score_range)) {
            return 2;
        } elseif ($this->credit_score_range > 524 && $this->credit_score_range < 600) {
            return 3;
        } else {
            return 10;
        }
    }

    private function getApplicableTier()
    {
        if ($this->getCreditScoreRange() == 10) {
            return 10;
        }

        if ($this->getResidentialStatusTier($this->getDepositPercentageTier()) == 1) {
            return 1;
        }

        if ($this->isBoarder() == 'Yes' || $this->input['credit_history'] == 'Paid Infringements') {
            return 3;
        }

        return $this->getCreditScoreRange();
    }

    private function getResidentialStatusTier($deposit_percentage)
    {
        if ($this->isPropertyOwner()) {
            return 1;
        } else {
            if ($this->input['residential_status'] == 'Renter - Agent' || $this->input['residential_status'] == 'Renter Private') {
                return ($deposit_percentage > 0.2) ? 1 : 2;
            } else {
                return 3;
            }
        }
    }

    private function getDepositPercentageTier()
    {
        if ($this->input['vehicle_purchase_price'] == 0) {
            return -1;
        } else {
            return ($this->input['deposit'] + $this->input['trade_in_amount'] - $this->input['payout_amount']) / $this->input['vehicle_purchase_price'];
        }
    }

    private function isBoarder()
    {
        return ($this->input['property_owner'] == 'No' && in_array($this->input['residential_status'], ['Boarder', 'Living with Parents'])) ? 'Yes' : 'No';
    }

    private function getMonthlyPayment($rate, $type)
    {
        // echo $rate; echo "<br>";
        $nper = $this->actual_term;
        $fv = ($this->residual_amount) ? $this->residual_amount : 0;
        $fee = self::MONTHLY_ACCOUNT_FEE;
        $pv = $this->naf;
        $paymentTerms = CommonHelper::getPaymentTermsType($this->input['payment_terms']);

        if ($type == 'actual') {
            $actualRates = $this->getActualRates();

            if ($this->input['loan_product'] == 'Commercial Asset') {
                $pv = -$this->naf - $this->getCommissionIncGst($rate, 'actual');

                return round((CommonHelper::pmt($actualRates['base-rate'] / 12, $nper, -$pv, $fv, $paymentTerms)) + $fee, 2);
            }

            return round((CommonHelper::pmt($actualRates['customer-rate'] / 12, $nper, $pv, $fv, 0)) + $fee, 2);
        }

        // dd($nper, $pv, $fv, $fee);

        return round((CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $paymentTerms)) + $fee, 2);
    }

    private function getMaxAllowableResidual()
    {
        $residualPercentage = $this->getResidualPercentage();

        if ($this->getAgeAtEot() > 10 || ($this->input['loan_product'] == 'Commercial Asset' && $this->isResidualOk() == 'NO')) {
            return 0;
        }

        return ($this->input['amount_required'] * $residualPercentage) / 100;
    }

    private function getResidualAmount()
    {
        $residualAmount = min(
            (float) $this->input['balloon_requested'], (float) $this->getMaxAllowableResidual()
        );

        return $residualAmount;
    }

    private function getMaxAllowableLtv()
    {
        return ($this->input['loan_product'] == 'Commercial Asset') ? $this->getCommercialAcceptableLVR() : $this->getConsumerMaxAllowableLtv();
    }

    private function getCommMaxAllowableTermBasedAge()
    {
        if ($this->vehicle_age <= 8) {
            return 84;
        } elseif ($this->vehicle_age <= 9 || $this->vehicle_age <= 10) {
            return 60;
        } elseif ($this->vehicle_age <= 11 || $this->vehicle_age <= 12) {
            return 36;
        } elseif ($this->vehicle_age <= 13) {
            return 0;
        }

        return 0;
    }

    private function getActualTerm()
    {
        // =IF(Inputs!C3="Consumer Asset",MIN(L28,L25),H108)
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return $this->getCommercialMaxAllowableTerm();
        }

        return min(max($this->getMinAllowableTerm(), $this->input['term_requested']), $this->getMaxAllowableTerm());
    }

    private function getCommercialMaxAllowableTerm()
    {
        if ($this->input['abn_registered_term'] < 2) {
            return self::$max_allowable_term_tier_3;
        }

        return min($this->getCommercialAdjustedTermRequest(), $this->getCommercialActualTerm(), $this->getCommMaxAllowableTermBasedAge());
    }

    // * Commercial Knockouts

    private function getClientAgeKnockoutStatus()
    {
        // =IF(OR(Inputs!I25="",Inputs!I25>=21),"Pass","Fail")

        $clientAge = InputHelper::getClientAge($this->input);

        if (empty($clientAge) || $clientAge >= 21) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getLoanAmountKnockoutStatus()
    {
        // dd($this->naf, $this->maxAllowableLoanSizeDealer());
        if ($this->input['loan_product'] == 'Commercial Asset' && ($this->naf > $this->maxAllowableLoan())) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getABNTermKnockoutStatus()
    {
        // =IF(Inputs!C3="Commercial Asset",IF(OR(H102=0,H102>1),"Pass","Fail"),"Pass")

        if ($this->input['loan_product'] == 'Commercial Asset') {
            if ($this->input['abn_registered_term'] >= 1) {
                return 'Pass';
            }

            return 'Fail';
        }

        return 'Pass';
    }

    private function getCommCreditScoreKnockoutStatus()
    {
        // =IF(Inputs!C27=0,"Pass",IF(Inputs!C3="Commercial Asset",IF(AND(H103=3,Inputs!C27<650),"Fail",IF(Inputs!C27<500,"Fail","Pass")),"Pass"))
        if ($this->input['credit_score_range'] == 0) {
            return 'Pass';
        }

        if ($this->input['loan_product'] == 'Commercial Asset') {
            if ($this->commercialTier == 3 && $this->input['credit_score_range'] < 650) {
                return 'Fail';
            } elseif ($this->input['credit_score_range'] < 500) {
                return 'Fail';
            } else {
                return 'Pass';
            }
        }

        return 'Pass';
    }

    private function getCommNonPropertyKnockoutStatus()
    {
        $deposit_percentage = $this->getDepositPercentageTier();

        if ($this->input['loan_product'] != 'Commercial Asset') {
            return 'Pass';
        } elseif ($this->isPropertyOwner()) {
            return 'Pass';
        } elseif ($deposit_percentage >= 0.2) {
            return 'Pass';
        } else {
            return 'Fail';
        }
    }

    private function getCommAssetTypeKnockoutStatus()
    {
        if ($this->input['loan_product'] == 'Commercial Asset'
            && ! ($this->input['asset_type'] === 'Motor Vehicle' || $this->input['sub_asset_type'] === 'Rigid Truck (> 4.5t)')
        ) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getTierKnockoutStatus()
    {
        // =IF(R26=10,"Fail",IF(AND(H19=3,H20=6),"Fail","Pass"))
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return 'Pass';
        }

        if ($this->applicable_tier == 10) {
            return 'Fail';
        }

        if ($this->applicable_tier == 3 && $this->getRateColumn() == 6) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getMaxLoanSizePropertyOwnerKnockOutStatus()
    {
        if ($this->input['loan_product'] != 'Commercial Asset'
            && $this->getApplicableTier() == 1
            && $this->input['credit_score_range'] < 600
            && $this->input['credit_score_range'] != 0
            && $this->input['amount_required'] > 40000
        ) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getTier3KnockoutStatus()
    {
        return ($this->getAssetType() != 'Motor Vehicle' && $this->getApplicableTier() == 3) ? 'Fail' : 'Pass';
    }

    private function getBuybackKnockoutStatus()
    {
        if ($this->input['vendor_type'] == 'Sale & Buy Back') {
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

    private function getTermKnockOutStatus()
    {
        if ($this->actual_term > 0) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getLoanProductKnockOutStatus()
    {
        if ($this->input['loan_product'] == 'Consumer Asset' || $this->input['loan_product'] == 'Commercial Asset') {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getEmploymentKnockOutStatus()
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return 'Pass';
        }

        if ($this->input['term_current_employment'] == '') {
            return 'Pass';
        }

        if ($this->input['employment_type'] == 'Self Employed - Sole Trader' || $this->input['employment_type'] == 'Self Employed - Company') {
            if ($this->input['term_current_employment'] > 0 && $this->input['term_current_employment'] < 12) {
                return 'Fail';
            }
        }

        if ($this->input['employment_type'] == 'Casual') {
            if ($this->input['term_current_employment'] > 0 && $this->input['term_current_employment'] < 12) {
                return 'Fail';
            }
        }

        if ($this->input['employment_type'] == 'Part Time') {
            if ($this->input['term_current_employment'] > 0 && $this->input['term_current_employment'] < 6) {
                return 'Fail';
            }
        }

        if ($this->input['employment_type'] == 'Full Time') {
            if ($this->input['term_current_employment'] > 0 && $this->input['term_current_employment'] < 2) {
                return 'Fail';
            }
        }

        return 'Pass';
    }

    private function getRetailValue()
    {
        return $this->input['vehicle_condition'] == 'New'
            ? (isset($this->input['dealer_retail']) ? $this->input['dealer_retail'] : 0)
            : (isset($this->input['retail_value']) ? $this->input['retail_value'] : 0);
    }

    private function getLTVKnockOutStatus()
    {
        if ($this->getRetailValue() < 1000) {
            if ($this->input['loan_product'] == 'Commercial Asset'
                && ! in_array($this->input['residential_status'], ['Own Outright', 'Mortgage'])
                && $this->input['property_owner'] != 'Yes'
            ) {
                $deposit_percentage = $this->getDepositPercentageTier();

                return ($deposit_percentage >= 0.2) ? 'Pass' : 'Fail';
            } else {
                return 'Pass';
            }
        }

        $nafAndRetail = ($this->getRetailValue() != 0) ? (($this->naf / $this->getRetailValue()) * 100) : 0;

        if (($this->max_allowable_ltv + 1) < $nafAndRetail) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getAssetTypeKnockOutStatus()
    {
        if ($this->input['loan_product'] == 'Consumer Asset'
            && ! ($this->input['asset_type'] == 'Motor Vehicle' || in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer', 'Motorhome', 'Motorbike - Road Registered']))
        ) {
            return 'Fail';
        }

        return 'Pass';
    }

    private function getAssetBrokerKnockOutStatus()
    {
        return ($this->input['loan_product'] == 'Consumer Asset' && $this->input['asset_broker'] == 'No') ? 'Fail' : 'Pass';
    }

    private function getMinLoanSizeKnockOutStatus()
    {
        if ($this->input['amount_required'] >= 5000) {
            return 'Pass';
        }

        return 'Fail';
    }

    private function getMaxLoanSizeKnockOutStatus()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            if ($this->naf > $this->getMaxLend()) {
                return 'Fail';
            }
        }

        return 'Pass';
    }

    private function getVehicleAgeKnockout()
    {
        return ($this->vehicle_age > 17) ? 'Fail' : 'Pass';
    }

    private function getNegativeEquityKnockoutStatus()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return ($this->getNegativeEquity() > 5000) ? 'Fail' : 'Pass';
        }

        return 'Pass';
    }

    private function getPreviousBankruptKnockoutStatus()
    {
        return ($this->input['previous_bankrupt'] == 'Yes') ? 'Fail' : 'Pass';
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
        return $this->lender_fee + self::PPSR;
    }

    private function getLenderFee()
    {
        if ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            return ($this->input['vendor_type'] == 'Dealer') ? 299 : 399;
        } else {
            return ($this->input['vendor_type'] == 'Dealer') ? 499 : 599;
        }
    }

    private function getRateColumn()
    {
        if ($this->input['vehicle_condition'] == 'New') {
            return 4;
        } elseif ($this->input['vehicle_condition'] == 'Used' && $this->vehicle_age < 2) {
            return 5;
        } elseif ($this->vehicle_age < 4) {
            return 6;
        } elseif ($this->vehicle_age < 8) {
            return 7;
        } elseif ($this->vehicle_age < 13) {
            return 8;
        }

        return 9;
    }

    private function getChartRate()
    {
        $tier_row = 'Tier '.$this->getApplicableTier();
        $category = ($this->isPropertyOwner()) ? 'asset backed rates' : 'non asset backed rates';

        switch ($this->getRateColumn()) {
            case 4:
                $vehicle_age_column = 'New';

                break;

            case 5:
                $vehicle_age_column = '0 - 1 Years';

                break;

            case 6:
                $vehicle_age_column = '2 - 3 Years';

                break;

            case 7:
                $vehicle_age_column = '4 - 7 Years';

                break;

            case 8:
                $vehicle_age_column = '8 - 12 Years';

                break;

            default:
                $vehicle_age_column = '13 - 17 Years';

                break;
        }

        $rate_info = $this->getPlentiBaseRatesTable()
            ->where('tier', $tier_row)
            ->where('vehicle_age', $vehicle_age_column)
            ->where('asset_type', 'Motor Vehicle')
            ->where('category', $category)
            ->first();

        return data_get($rate_info, 'rate') ? data_get($rate_info, 'rate') + array_sum($this->getRateLoadings()) : 0;
    }

    private function getAssetType()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle') {
            return 'Motor Vehicle';
        } elseif (in_array($this->input['sub_asset_type'], ['Camper Trailer', 'Motorhome', 'Caravan'])) {
            return 'Caravan';
        } elseif ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            return 'Motorbike';
        }

        return 'Commercial Asset';
    }

    private function getRequestedRate()
    {
        $chartRate = $this->getChartRate();

        // dd($chartRate);

        // dd($this->input['customer_discount_rate']);

        if ($this->input['loan_product'] == 'Commercial Asset') {
            return $this->input['requested_writing_rate'];
        } else {
            return $chartRate - $this->input['customer_discount_rate'];
        }
    }

    private function getWritingRate()
    {
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return $this->getCommercialWritingRate();
        }
        // =IF(D20>D19,D19,IF(D20<D27,D27,D20))
        $requested_writing_rate = $this->getRequestedRate();
        $chart_rate = $this->getChartRate();
        $base_rate = $this->getActualBaseRate();

        if ($requested_writing_rate > $chart_rate) {
            return $chart_rate;
        }

        if ($requested_writing_rate < $base_rate) {
            return $base_rate;
        }

        return $requested_writing_rate;
    }

    private function getCommissionIncGst($rate, $type = null)
    {
        // =((IF(D32=0,0,IF($rate<D27,D33,(D33)*D31)))*1.1)*D40
        if ($this->input['loan_product'] == 'Commercial Asset') {
            if ($type == 'actual') {
                if ((InputHelper::checkInputValue($this->input, 'requested_writing_rate'))) {
                    return $this->getMaxEarnNetOfGst($this->earn_rate_index);
                }

                return $this->getAsDollarFigureOrPercentageA()['actual'] * 1.1;
            }

            if ($type == 'max') {
                $maxEarnRateIndex = (count($this->earn_rates) - 1);

                return $this->getMaxEarnNetOfGst($maxEarnRateIndex);
            }
        } else {
            switch ($type) {
                case 'base':
                    $result_rate = 0;

                    if ($this->getCommissionTermCalc() == 0) {
                        return 0;
                    }

                    $hidden_rate = $this->computeCommision($rate);

                    if ($rate < $this->getActualBaseRate()) {
                        $result_rate = $hidden_rate;
                    } else {
                        $result_rate = $hidden_rate * $this->getOversRate();
                    }

                    return round($result_rate * 1.1 * (1 / self::$applicable_commission_scale), 2);

                case 'actual':
                    return $this->getActualBrokerage();

                default:
                    return $this->getConsumerCommissionIncGst()[$type];
            }
        }

        return 0;
    }

    private function getCommissionBreakdown()
    {
        $variables = [];

        $variables['max_brokerage'] = $this->naf * 5 / 100;
        $variables['discount'] = ($this->input['customer_discount_rate'] > 2) ? 2 : $this->input['customer_discount_rate'];
        $variables['discount_percent'] = $variables['discount'] * 50 / 100;
        $variables['discount_brokerage_by'] = $variables['max_brokerage'] * $variables['discount_percent'];
        $variables['brokerage_with_discount'] = $variables['max_brokerage'] - $variables['discount_brokerage_by'];

        return $variables;
    }

    private function getConsumerCommissionIncGst()
    {
        $actual_brokerage = 0;
        $max_gst = 0;
        $commissionBreakdown = $this->getCommissionBreakdown();

        if ($this->getActualTerm() >= 60) {
            $actual_brokerage = ($commissionBreakdown['max_brokerage'] - $commissionBreakdown['discount_brokerage_by']);
            $max_gst = $commissionBreakdown['max_brokerage'];
        } elseif ($this->getActualTerm() == 48) {
            $actual_brokerage = ($commissionBreakdown['brokerage_with_discount'] * 80 / 100);
            $max_gst = ($commissionBreakdown['max_brokerage'] * 80 / 100);
        } elseif ($this->getActualTerm() == 36) {
            $actual_brokerage = ($commissionBreakdown['brokerage_with_discount'] * 60 / 100);
            $max_gst = ($commissionBreakdown['max_brokerage'] * 60 / 100);
        } elseif ($this->getActualTerm() == 24) {
            $actual_brokerage = ($commissionBreakdown['brokerage_with_discount'] * 40 / 100);
            $max_gst = ($commissionBreakdown['max_brokerage'] * 40 / 100);
        }

        return [
            'actual' => round($actual_brokerage, 2),
            'max' => round($max_gst, 2),
        ];
    }

    private function getMaximumRate()
    {
        // =IF(Inputs!$C$3="Consumer Asset",$D$19,$D$117)
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return $this->getMaxEarnRow();
        } else {
            return $this->chart_rate;
        }

        // return $this->base_rate;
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

    // D27, the other base rate seems to be chart rate
    private function getActualBaseRate()
    {
        if ($this->input['loan_product'] == 'Consumer Asset') {
            return $this->getChartRate() - 2;
        }

        return $this->getCommercialBaseRate();
        // subtract 2%
    }

    // =IF(R26=1,80%,IF(R26=2,75%,70%))
    // d31
    private function getOversRate()
    {
        // $rate; // percentage
        // switch ($this->getApplicableTier()) {
        //     case 1: $rate = 80; break;
        //     case 2: $rate = 75; break;
        //     default: $rate = 70; break;
        // }

        return 80;
    }

    // =IF(L29>60,60,L29)
    // d32
    private function getCommissionTermCalc()
    {
        $actual_term = $this->getActualTerm();

        return $actual_term > 60 ? 60 : $actual_term;
    }

    private function computeCommision($rate)
    {
        if ($this->getCommissionTermCalc() === 0) {
            $commision = 0;
        } else {
            $nper = $this->getCommissionTermCalc();
            $pv = $this->getNAF();
            $fv = 0;
            $type = $this->input['employment_type'] == 'Arrears' ? 0 : 1;

            $pmt_one = CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $type);
            $pmt_two = CommonHelper::pmt($this->getActualBaseRate() / 12, $nper, $pv, $fv, $type);

            $commision = ($pmt_one - $pmt_two) * $this->getCommissionTermCalc();
        }

        return $commision;
    }

    // ********* THIS IS FOR COMMERCIAL PLENTI

    private function getResidualPercentage()
    {
        // * make a table of Balloon Guidelines
        $arr = [
            '12' => 0,
            '24' => 50,
            '36' => 50,
            '48' => 45,
            '60' => 35,
            '>60' => 0,
        ];

        // * if All Others then return 0

        $termColumn = $this->actual_term;

        if ($this->actual_term > 60) {
            $termColumn = '>60';
        }

        // * =IF(Inputs!C4="MotorVehicle","a","b")

        if ($this->input['asset_type'] === 'Motor Vehicle' && $this->actual_term > 0) {
            // $assetRow = 'Motor Vehicle';
            return $arr[$termColumn];
        } else {
            return 0;
        }
    }

    private function getBrokerageLoadingRates()
    {
        return [0.00, 0.50, 1.00, 1.50, 2.00, 2.50, 3.00, 3.50, 4.00, 4.50, 5.00, 5.50, 6.00, 6.50, 7.00, 7.50, 8.00];
    }

    private function getMaxEarnNetOfGst($index)
    {
        // echo $this->input['amount_required'] .' * ' .$this->getBrokerageLoadingRates()[$index]; echo "<br>";
        return $this->input['amount_required'] * $this->getBrokerageLoadingRates()[$index] / 100;
    }

    private function getMaxEarnNaf($index)
    {
        // echo $this->getMaxEarnNetOfGst($index); echo "<br>";
        return $this->naf + $this->getMaxEarnNetOfGst($index);
    }

    private function rates()
    {
        return [
            '9' => 0.50,
            '10' => 0.50,
            '11' => 1.00,
            '12' => 1.00,
            '13' => 1.50,
            '14' => 1.50,
            '15' => 2.00,
            '16' => 2.00,
        ];
    }

    private function getMaxEarnPayment($index)
    {
        $rate = $index >= 9 ? $this->rates()[$index] + $this->base_rate : $this->base_rate;
        $nper = $this->input['term_requested'];
        $pv = $this->getMaxEarnNaf($index);

        $fv = $this->residual_amount;

        $max_earn_payment = CommonHelper::pmt($rate / 12, $nper, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms']));

        return round($max_earn_payment, 2);
    }

    private function getMaxRateToCustomer($index)
    {
        $nper = $this->input['term_requested'];
        $pmt = $this->getMaxEarnPayment($index);
        $pv = $this->naf;
        $fv = $this->residual_amount;

        return CommonHelper::rate($nper, $pmt, $pv, $fv, CommonHelper::getPaymentTermsType($this->input['payment_terms'])) * 12;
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

    private function getCommercialWritingRate()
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

    // * calculate baserate

    private function getCommercialTier() // G103
    {
        $tierGST = 3;
        $tierABN = 2;

        if (isset($this->input['gst_registered_term'])) {
            if ($this->input['gst_registered_term'] >= 2) {
                $tierGST = 1;
            } elseif ($this->input['gst_registered_term'] >= 1 && $this->input['gst_registered_term'] < 2) {
                $tierGST = 2;
            }
        }

        if (isset($this->input['abn_registered_term'])) {
            if ($this->input['abn_registered_term'] >= 4) {
                $tierABN = 1;
            } elseif ($this->input['abn_registered_term'] < 2) {
                $tierABN = 3;
            }
        }

        return max($tierGST, $tierABN);
    }

    private function maxAllowableLoanSizeDealer() // G104
    {
        // =IF(H103=1,100000,IF(H103=2,75000,IF(H101>0,350000,20000)))

        if ($this->commercialTier == 1) {
            return 125000;
        } elseif ($this->commercialTier == 2) {
            return 100000;
        } elseif ($this->input['gst_registered_term'] > 0) {
            return 40000;
        } else {
            return 30000;
        }
    }

    private function maxAllowableLoanSizePrivate()
    {
        return ($this->input['vendor_type'] == 'Private Sale') ? 100000 : 125000;
    }

    private function maxAllowableLoan()
    {
        return min($this->maxAllowableLoanSizeDealer(), $this->maxAllowableLoanSizePrivate());
    }

    private function isResidualOk()
    {
        // =IF(OR(H103=3,L32>4,Inputs!H15>8),"No","Yes")
        $ageAtEot = $this->getAgeAtEot();

        if ($this->commercialTier == 3 || $this->vehicle_age > 4 || $ageAtEot > 8) {
            return 'NO';
        }

        return 'YES';
    }

    private function getAgeAtEot()
    {
        $termYears = $this->input['term_requested'] / 12;

        return $this->vehicle_age + $termYears;
    }

    private function getCommercialAdjustedTermRequest() // G107
    {
        // =IF(L27<=36,36,IF(L27<=60,60,84))
        if ($this->input['term_requested'] <= 36) {
            return 36;
        } elseif ($this->input['term_requested'] <= 60) {
            return 60;
        } else {
            return 84;
        }
    }

    private function getCommercialActualTerm() // H108
    {
        // =IF(H103=3,MIN(60,H107),H107)
        $termRequest = $this->getCommercialAdjustedTermRequest();

        if ($this->commercialTier == 3) {
            return min(60, $termRequest);
        } else {
            return $termRequest;
        }
    }

    private function getCommercialMaxBrokerage() // H110
    {
        // =MAX(990,L43*0.1)
        return max(990, ($this->input['amount_required'] * 0.1));
    }

    private function getCommercialAcceptableLVR() // H112 //* check if we need to change this into decimal e.g 1.5, 1.3, 0.9
    {
        // =IF(OR(Q22="Mortgage",Q22="Own Outright"),IF(AND(Inputs!C13="Dealer",H103<3),150%,130%),90%)
        if ($this->input['residential_status'] == 'Mortgage' || $this->input['residential_status'] == 'Own Outright') {
            if ($this->input['vendor_type'] == 'Dealer' && $this->commercialTier < 3) {
                return 150;
            } else {
                return 130;
            }
        } else {
            return ($this->input['vendor_type'] == 'Dealer') ? 130 : 90;
        }
    }

    private function getCommercialBaseRate()
    {
        // =IF(L32<2,4,IF(L32<4,5,IF(L32<8,6,7)))
        if ($this->vehicle_age < 2) {
            $vehicleAgeColumn = '0 - 1 Years';
        } elseif ($this->vehicle_age < 4) {
            $vehicleAgeColumn = '2 - 3 Years';
        } elseif ($this->vehicle_age < 8) {
            $vehicleAgeColumn = '4 - 7 Years';
        } else {
            $vehicleAgeColumn = '8 - 12 Years';
        }

        $category = $this->isPropertyOwner() ? 'asset backed rates' : 'non asset backed rates';

        $rate_info = $this->getPlentiBaseRatesTable()
            ->where('vehicle_age', $vehicleAgeColumn)
            ->where('asset_type', 'Commercial Asset')
            ->where('category', $category)
            ->where('tier', 'Tier '.$this->commercialTier)
            ->first();

        // dd($this->commercialTier, $vehicleAgeColumn, $rate_info);
        if (! empty($rate_info)) {
            return $rate_info->rate + array_sum($this->getRateLoadings());
        }
    }

    private function getMaxEarnRow()
    {
        if (is_array($this->earn_rates)) {
            return max($this->earn_rates);
        }
    }

    private function isPropertyOwner()
    {
        return (in_array($this->input['residential_status'], ['Mortgage', 'Own Outright']) || $this->input['property_owner'] == 'Yes') ? true : false;
    }

    private function getLTV()
    {
        return ($this->getRetailValue() > 1000) ? round($this->getNAF() / $this->getRetailValue(), 2) : 0;
    }

    private function getMaxLend()
    {
        // Max lend if Boarder, and credit score under 600
        $rule1 = 125000;

        if (($this->credit_score_range > 1 && $this->credit_score_range < 600)
            && in_array($this->input['residential_status'], ['Boarder', 'Living With Parents'])
        ) {
            $rule1 = 30000;
        }

        // Max lend if over 140% LVR (dealer)
        $rule2 = 125000;

        if ($this->input['vendor_type'] == 'Dealer' && $this->getLTV() > 1.4) {
            if ($this->input['asset_type'] === 'Motor Vehicle') {
                $rule2 = 50000;
            }

            if (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer'])) {
                $rule2 = 30000;
            }

            if ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
                $rule2 = 20000;
            }
        }

        // Max lend if over 115% LVR (with credit score under 600)
        $rule3 = 125000;

        if ($this->credit_score_range < 600 && $this->credit_score_range > 0 && $this->getLTV() > 1.15) {
            $rule3 = 30000;
        }

        // Max lend if over 130% LVR (private sale)
        $rule4 = 125000;

        if ($this->input['vendor_type'] == 'Private Sale' && $this->getLTV() > 1.3) {
            if ($this->input['asset_type'] === 'Motor Vehicle') {
                $rule4 = 50000;
            }

            if (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer'])) {
                $rule4 = 30000;
            }

            if ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
                $rule4 = 20000;
            }
        }

        // Max Lend for pirvate sales
        $rule5 = ($this->input['vendor_type'] == 'Private Sale') ? 100000 : 125000;

        // Max Loan for Tier 3
        $rule6 = 125000;

        if ($this->getApplicableTier() == 3 || ($this->credit_score_range < 600 && $this->credit_score_range > 1)) {
            $rule6 = 40000;
        }

        // Max Lend (Resi Status)
        $rule7 = 125000;

        if (in_array($this->input['residential_status'], ['Boarder', 'Living With Parents'])) {
            $rule7 = 30000;
        } elseif (! in_array($this->input['residential_status'], ['Mortgage', 'Own Outright'])) {
            $rule7 = 100000;
        }

        // Max Lend for Asset
        $rule8 = 0;

        if ($this->getAssetType() == 'Motor Vehicle') {
            $rule8 = 125000;
        } elseif ($this->getAssetType() == 'Caravan') {
            $rule8 = 110000;
        } elseif ($this->getAssetType() == 'Motorbike') {
            $rule8 = 50000;
        }

        return min($rule1, $rule2, $rule3, $rule4, $rule5, $rule6, $rule7, $rule8);
    }

    private function getMaxAllowableLtvChart()
    {
        // Sale Type Tier 1 and 2
        $rule1 = 180;

        if ($this->input['vendor_type'] == 'Private Sale') {
            $rule1 = 150;
        } elseif ($this->input['vendor_type'] == 'Refinance') {
            $rule1 = 130;
        }

        // Tier 3
        $rule2 = ($this->getApplicableTier() == 3) ? 150 : 180;

        // Credit Score under 600
        $rule3 = 180;

        if ($this->getApplicableTier() == 3 || ($this->credit_score_range < 600 && $this->credit_score_range > 1)) {
            $rule3 = 150;
        }

        return min($rule1, $rule2, $rule3);
    }

    private function getMinAllowableTerm()
    {
        $rateLoadings = $this->dependentRateLoadings();

        if (($rateLoadings['LVR over 140% for Dealer Sales for tier 1 and 2'] == 1)
            || $this->vehicle_age > 13
            || ($rateLoadings['LVR over 130% for Private Sales for tier 1 and 2'] == 1)
            || ($rateLoadings['LVR over 115% for Tier 3'] == 2)
            || ($rateLoadings['LVR over 115% and Credit score under 600'] == 2)
        ) {
            return 36;
        }

        return 24;
    }

    private function getAsDollarFigureOrPercentageA()
    {
        $variables = [];
        $nafBeforeFees = $this->input['amount_required'];

        $variables['max_brokerage'] = (($nafBeforeFees * 8) / 1.1) / 100;

        $variables['requested'] = (InputHelper::checkInputValue($this->input, 'brokerage_amount')) ? $this->input['brokerage_amount'] : 0;

        $variables['actual'] = min($variables['max_brokerage'], $variables['requested']);

        $variables['actual_inc_gst'] = $variables['actual'] * 1.1;

        $variables['brokerage_percent'] = $variables['actual_inc_gst'] / $nafBeforeFees;

        $variables['rate_addon'] = $this->getRateAddOn($variables['brokerage_percent'] * 100);

        return $variables;
    }

    private function getRateAddOn($actual)
    {
        if ($actual > 7) {
            return 2;
        } elseif ($actual > 6) {
            return 1.5;
        } elseif ($actual > 5) {
            return 1;
        } elseif ($actual > 4) {
            return 0.5;
        }

        return 0;
    }

    private function getAsDollarFigureOrPercentageB()
    {
        $variables = [];
        $baseRate = $this->getCommercialBaseRate();
        $percentageA = $this->getAsDollarFigureOrPercentageA();
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getResidualAmount();
        $paymentTerms = CommonHelper::getPaymentTermsType($this->input['payment_terms']);
        $naf = $this->getNAF();

        $variables['lender_rate'] = $baseRate + $percentageA['rate_addon'];

        $variables['naf_inc_brokerage'] = $percentageA['actual_inc_gst'] + $naf;

        $variables['payment'] = CommonHelper::pmt($variables['lender_rate'] / 12, $actualTerm, $variables['naf_inc_brokerage'], $residualAmount, $paymentTerms);

        $variables['customer_rate'] = CommonHelper::rate($actualTerm, $variables['payment'], $naf, $residualAmount, $paymentTerms) * 12;

        return $variables;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->total_actual_fees;

        return CommonHelper::pmt($this->getActualRates()['customer-rate'] / 12, 60, -$pv, 0, 0) + self::MONTHLY_ACCOUNT_FEE;
    }

    private function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    private function getActualBrokerage()
    {
        $actualTerm = $this->getActualTerm();
        $commissionBreakdown = $this->getCommissionBreakdown();

        if ($actualTerm >= 60) {
            return $commissionBreakdown['max_brokerage'] - $commissionBreakdown['discount_brokerage_by'];
        } elseif ($actualTerm == 48) {
            return $commissionBreakdown['brokerage_with_discount'] * 80 / 100;
        } elseif ($actualTerm == 36) {
            return $commissionBreakdown['brokerage_with_discount'] * 60 / 100;
        } elseif ($actualTerm == 24) {
            return $commissionBreakdown['brokerage_with_discount'] * 40 / 100;
        }
    }

    private function getNegativeEquity()
    {
        return $this->input['payout_amount'] - $this->input['trade_in_amount'] - $this->input['deposit'];
    }
}
