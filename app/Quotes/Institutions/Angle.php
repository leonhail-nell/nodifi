<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Angle\Calculations;
use App\Quotes\Institutions\Angle\KnockOuts;
use App\Quotes\Models\QuoteLender;

class Angle
{
    const LENDER_ESTABLISHMENT_FEE = 540;

    const PRIVATE_SALE_FEE = 700;

    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 4.95;

    const MINIMUM_BROKER_FEE = 0;

    const MAXIMUM_BROKER_FEE = 1400;

    const RATE_DISCOUNT = -.5;

    protected $name = 'Angle';

    protected $logo = 'lender-logo-angle';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['ppsr'] = self::PPSR;
        $this->constants['lender_establishment_fee'] = self::LENDER_ESTABLISHMENT_FEE;
        $this->constants['private_sale_fee'] = self::PRIVATE_SALE_FEE;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constants['maximum_broker_fee'] = self::MAXIMUM_BROKER_FEE;
        $this->constants['rate_discount'] = self::RATE_DISCOUNT;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $calc = new Calculations($this->input, $this->constants);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $knockouts->assessAgeEot($calc->getAdjustedAgeEOT(), $calc->getMaxAgeEot());
        $knockouts->assessCommercialOnly($this->input['loan_product']);
        $knockouts->assessPreviousBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessMaxAssetPriceOrNaf($this->input['asset_type'], $this->input['amount_required'], $calc->getNaf(), $calc->getMaxLend());
        $knockouts->assessLtv($calc->getRetailGlassesValue(), $this->input['asset_type'], $calc->getLTVApplicable(), $calc->getMaxAllowableLTV());
        $knockouts->assessUnacceptableAssets($calc->getAssetCategory());
        $knockouts->assessVendorType($this->input['vendor_type']);
        $knockouts->assessCreditScore($this->input['business_income_verification_method'], $this->input['credit_score_range'], $calc->getMinAllowableCreditScore(), $calc->getMinAllowableCreditScoreSelfDec());
        $knockouts->assesAssetCategoryOk($calc->getAssetCategory(), $calc->getAbnZeroTwo());
        $knockouts->assesDepositNotAssetBacked($calc->getDepositPercent(), $this->input['residential_status'], $this->input['property_owner']);
        $knockouts->assesDepositABNNeed($calc->getDepositPercent(), $this->input['abn_registered_term']);
        $knockouts->assessCantDoUnderLowDoc($this->input['residential_status'], $this->input['property_owner'], $this->input['business_income_verification_method']);
        // $knockouts->assessSecondaryAndTertiaryStartTerm($calc->getAssetCategory(), $this->constants['vehicle_age']);
        $knockouts->assessMotorVehicleCost($this->input['asset_type'], $this->input['vehicle_purchase_price']);
        $knockouts->assessIncomeVerification($this->input['business_income_verification_method'], $this->input['abn_registered_term'], $calc->getNaf(), $calc->getResidenceDetailed());

        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = $this->logo;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $rates = $calc->getRates();

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['actual']['base-rate'],
                'Customer Rate' => round($rates['actual']['customer-rate'], 2),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['customer-rate'], 'actual'),
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'actual'),
                'Bank Fees' => $calc->getTotalActualLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
                'Risk Fee' => 0,
                'PPSR Fee' => 0,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer-rate'], 'base'),
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'base'),
                'Bank Fees' => $calc->getTotalActualLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => round($rates['max']['customer-rate'], 2),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer-rate'], 'max'),
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'max'),
                'Bank Fees' => $calc->getTotalActualLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => $this->constants['monthly_account_fee'],
                'setup_risk_fee' => $calc->getTotalActualLenderFees() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
