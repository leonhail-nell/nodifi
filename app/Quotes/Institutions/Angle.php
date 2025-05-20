<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\Angle\Calculations;
use App\Quotes\Institutions\Angle\Definitions;
use App\Quotes\Institutions\Angle\KnockOuts;

class Angle extends Institution implements Definitions
{
    public function getOutput()
    {
        $knockouts = new KnockOuts();
        $calc = new Calculations($this->input);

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
        $knockouts->assessMotorVehicleCost($this->input['asset_type'], $this->input['vehicle_purchase_price']);
        $knockouts->assessIncomeVerification($this->input['business_income_verification_method'], $this->input['abn_registered_term'], $calc->getNaf(), $calc->getResidenceDetailed());

        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $calc->getTotalActualLenderFees() - static::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
