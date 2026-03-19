<?php

namespace App\Quotes\Institutions;

use App\Enums\LoanTerm;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\ElectricVehicle;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Plenti\Definitions;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Plenti extends Institution implements Definitions
{
    public static $commercial_lender_fee = 599;

    public static $min_allowable_term = 36;

    // static $maximum_broker_fee = 2500;
    // static $maximum_allowable_residual = 0;
    public static $applicable_commission_scale = 100; // percentage

    public static $max_allowable_term_tier_3 = 60;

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

    public function getPlentiBaseRatesTable(): Collection
    {
        return once(fn () => DB::connection('quotes')->table('plenti_base_rates')->get());
    }

    public function getOutput()
    {
        $this->input['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? $this->input['customer_discount_rate'] : 0;
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $input = $this->input; // TODO: refactor - remove the need for this.

        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = $this->getSupportingDocs();

        $globalKnockOuts = InputHelper::getGlobalKnockOuts($this->input);

        if ($globalKnockOuts) {
            $output['quotable'] = 'No';

            return $output;
        }

        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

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
            'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            'Risk Fee' => 0,
            'PPSR Fee' => static::PPSR,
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
            'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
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
            'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
        ];

        // Max Rate Payment
        $output['comparison_rate'] = [
            'Customer Rate' => round($this->getComparisonRate(), 2),
        ];

        $output['variables'] = [
            'ppsr' => static::PPSR,
            'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
            'setup_risk_fee' => self::RISK_FEE,
        ];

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
        $knockOuts['GST Length'] = $this->getGSTLengthKnockoutStatus();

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
            'Asset Age at EOT over 15 years' => $this->assetAgeEOTRateAddOn(),
            'Electric Vehicle Discount' => $this->electricVehicleRateAddOn(),
            'Private Sale' => $this->privateSaleRateLoading(),
        ])->toArray();
    }

    public function sevenYearTermRateAddOn(): float
    {
        return $this->actual_term > 60 ? self::YEAR_TERM_RATE_LOADING : 0.0;
    }

    public function assetAgeEOTRateAddOn(): float
    {
        return $this->getVehicleAgeAtEOT() > 15 ? self::ASSET_AGE_RATE_LOADING : 0.0;
    }

    public function electricVehicleRateAddOn(): float
    {
        return $this->input->electricVehicle === ElectricVehicle::FullElectric->value
            ? self::ELECTRIC_VEHICLE_DISCOUNT
            : 0.0;
    }

    public function privateSaleRateLoading(): float
    {
        return ! $this->input->vendorType?->isDealer() ? self::PRIVATE_SALE_RATE_LOADING : 0.0;
    }

    public function maxAllowableLoanSizeDealer(): int
    {
        $commercialTier = $this->getCommercialTier();

        return match (true) {
            $commercialTier === 1 => self::MAX_ALLOWABLE_LOAN_SIZE_TIER_1,
            $commercialTier === 2 => self::MAX_ALLOWABLE_LOAN_SIZE_TIER_2,
            $this->input->gstRegisteredTerm > 0 => self::MAX_ALLOWABLE_LOAN_SIZE_GST,
            default => self::MAX_ALLOWABLE_LOAN_SIZE_DEALER
        };
    }

    public function maxAllowableLoanSizePrivate(): int
    {
        if ($this->input->vendorType?->isPrivateSale()) {
            return $this->getCommercialTier() === 1
                ? self::MAX_ALLOWABLE_LOAN_SIZE_TIER_1
                : self::MAX_ALLOWABLE_LOAN_SIZE_PRIVATE;
        }

        return self::MAX_ALLOWABLE_LOAN_SIZE_NON_PRIVATE;
    }

    public function getCommMaxAllowableTermBasedAge(): int
    {
        return match (true) {
            $this->input->securityAge() <= 8 => LoanTerm::TERM_84_MONTHS->value,
            $this->input->securityAge() <= 9 => LoanTerm::TERM_72_MONTHS->value,
            $this->input->securityAge() <= 10 => LoanTerm::TERM_60_MONTHS->value,
            $this->input->securityAge() <= 11 => LoanTerm::TERM_48_MONTHS->value,
            $this->input->securityAge() <= 12 => LoanTerm::TERM_36_MONTHS->value,
            default => 0,
        };
    }

    public function getCommercialAdjustedTermRequest(): int
    {
        return $this->input->termRequested <= LoanTerm::TERM_24_MONTHS->value
            ? LoanTerm::TERM_24_MONTHS->value
            : $this->input->termRequested;
    }

    public function getMaxLend(): float
    {
        return min(
            $this->maxLendBoarderCreditScore(),
            $this->maxLendDealerLvr(),
            $this->maxLendCreditScoreLvr(),
            $this->maxLendPrivateSaleLvr(),
            $this->maxLendPrivateSale(),
            $this->maxLendTier3(),
            $this->maxLendResidentialStatus(),
            $this->maxLendAssetType(),
            $this->maxLendOverQualifications()
        );
    }

    public function maxLendBoarderCreditScore(): float
    {
        if (($this->input->creditScoreRange > 1 && $this->credit_score_range < 600)
            && $this->input->isLivingWithOthers()) {
            return self::MAX_LEND_BOARDER_CREDIT_SCORE_LOW;
        }

        return self::MAX_LEND_BOARDER_CREDIT_SCORE_STANDARD;
    }

    public function maxLendDealerLvr(): float
    {
        if ($this->input->vendorType?->isDealer() && $this->getLTV() > 1.4) {
            return $this->maxLendAsset();
        }

        return self::MAX_LEND_DEALER_LVR_DEFAULT;
    }

    public function maxLendCreditScoreLvr(): float
    {
        return ($this->input->creditScoreRange < 600 && $this->input->creditScoreRange > 0 && $this->getLTV() > 1.15)
            ? self::MAX_LEND_CREDIT_SCORE_STANDARD
            : self::MAX_LEND_CREDIT_SCORE_DEFAULT;
    }

    public function maxLendPrivateSaleLvr(): float
    {
        if ($this->input->vendorType?->isPrivateSale() && $this->getLTV() > 1.3) {
            return $this->maxLendAsset();
        }

        return self::MAX_LEND_PRIVATE_SALE_LVR_DEFAULT;
    }

    public function maxLendAsset(): float
    {
        return match (true) {
            $this->input->assetType === AssetType::MotorVehicle->value => self::MAX_LEND_MOTOR_VEHICLE,
            $this->input->subAssetType === AssetTypeLeisure::Caravan->value,
            $this->input->subAssetType === AssetTypeLeisure::CamperTrailer->value => self::MAX_LEND_CARAVAN_CAMPER_TRAILER,
            $this->input->subAssetType === AssetTypeLeisure::MotorbikeRoadRegistered->value => self::MAX_LEND_MOTORBIKE,
            default => self::MAX_LEND_LVR_DEFAULT,
        };
    }

    public function maxLendPrivateSale(): float
    {
        return $this->input->vendorType?->isPrivateSale() ? self::MAX_LEND_PRIVATE_SALE_STANDARD : self::MAX_LEND_PRIVATE_SALE_DEFAULT;
    }

    public function maxLendTier3(): float
    {
        if ($this->getApplicableTier() == 3 || ($this->input->creditScoreRange < 600 && $this->input->creditScoreRange > 0)) {
            return self::MAX_LEND_TIER_3_STANDARD;
        }

        return self::MAX_LEND_TIER_3_DEFAULT;
    }

    public function maxLendResidentialStatus(): float
    {
        return match (true) {
            $this->input->isLivingWithOthers() => self::MAX_LEND_LIVING_WITH_OTHERS,
            ! $this->input->isPropertyOwner() => self::MAX_LEND_NON_PROPERTY_OWNER,
            default => self::MAX_LEND_PROPERTY_OWNER,
        };
    }

    public function maxLendAssetType(): float
    {
        return match ($this->getApplicableTier()) {
            1 => self::MAX_LEND_TIER_1,
            2 => self::MAX_LEND_TIER_2,
            default => self::MAX_LEND_TIER_3,
        };
    }

    public function maxLendOverQualifications(): float
    {
        if ($this->input->employmentType()?->isFullTime() && $this->input->creditScoreRange < 600) {
            return $this->input->isPropertyOwner() ? self::MAX_LEND_OVER_125K_STANDARD : self::MAX_LEND_OVER_125K_DEFAULT;
        }

        return self::MAX_LEND_OVER_125K_DEFAULT;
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
        if ($this->input->isPropertyOwner()) {
            return 1;
        } else {
            if ($this->input->isRenter()) {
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
        $fee = static::MONTHLY_ACCOUNT_FEE;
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
            return static::$max_allowable_term_tier_3;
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
        } elseif ($this->input->isPropertyOwner()) {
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

    private function getTierKnockoutStatus(): string
    {
        return match (true) {
            $this->input->loanProduct?->isCommercialAsset() => 'Pass',
            $this->applicable_tier === 10 => 'Fail',
            default => 'Pass'
        };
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
        if ($this->input['vendor_type'] == 'Sale & Buyback') {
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

    private function getEmploymentKnockOutStatus(): string
    {
        return match (true) {
            $this->input->termCurrentEmployment === 0,
            $this->input->loanProduct?->isCommercialAsset() => true,
            $this->input->employmentType()?->isSelfEmployed() => $this->input->termCurrentEmployment >= 12,
            $this->input->employmentType()?->isCasual() => $this->input->termCurrentEmployment >= 6,
            $this->input->employmentType()?->isPartTime() => $this->input->termCurrentEmployment >= 3,
            $this->input->employmentType()?->isFullTime() => $this->input->termCurrentEmployment >= 2,
            default => true,
        } ? 'Pass' : 'Fail';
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
                && ! $this->input->isPropertyOwner()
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
        return ($this->input['loan_product'] == 'Consumer Asset' && ! $this->input->isAssetBroker()) ? 'Fail' : 'Pass';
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

    private function getGSTLengthKnockoutStatus(): string
    {
        if ($this->input->loanProduct?->isCommercialAsset()) {
            return ($this->input->gstRegisteredTerm < 0.25) ? 'Fail' : 'Pass';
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
        return $this->lender_fee + static::PPSR;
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
        $category = ($this->input->isPropertyOwner()) ? 'asset backed rates' : 'non asset backed rates';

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

        $category = $this->input->isPropertyOwner() ? 'asset backed rates' : 'non asset backed rates';

        $rate_info = $this->getPlentiBaseRatesTable()
            ->where('vehicle_age', $vehicleAgeColumn)
            ->where('asset_type', 'Commercial Asset')
            ->where('category', $category)
            ->where('tier', 'Tier '.$this->commercialTier)
            ->first();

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

    private function getLTV()
    {
        return ($this->getRetailValue() > 1000) ? round($this->getNAF() / $this->getRetailValue(), 2) : 0;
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

        return CommonHelper::pmt($this->getActualRates()['customer-rate'] / 12, 60, -$pv, 0, 0) + static::MONTHLY_ACCOUNT_FEE;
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
