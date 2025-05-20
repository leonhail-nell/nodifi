<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\Pepper\Calculations;
use App\Quotes\Institutions\Pepper\Definitions;
use App\Quotes\Institutions\Pepper\KnockOuts;

class Pepper extends Institution implements Definitions
{
    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $rates = $calc->getRates();

        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assessCommercialOnly($this->input['loan_product']);
        $knockouts->assessPreviousBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessMaxLoanSizeIfSelfDec($calc->isSelfDec(), $calc->getNaf(), $calc->getCommisionIncGST($rates, 'actual'), $calc->getMaxAllowableNAF());
        $knockouts->assessRefinance($this->input['vendor_type']);
        $knockouts->assessLtv($this->input['asset_type'], $calc->getRetailGlassesValue(), $calc->getLTVApplicable(), $calc->getMaxAllowableLTV());
        $knockouts->assessUnacceptableAssets($this->input['sub_asset_type'], $calc->isMarine());
        $knockouts->assessFastTrackAbn($calc->isSelfDec(), $this->input['abn_registered_term']);
        $knockouts->assessPrivateSale($this->input['vendor_type'], $calc->getAssetCategory());
        $knockouts->assessTierCAsset($calc->getTier(), $calc->getAssetCategory());
        $knockouts->accessCaravansTierAandBOnly($this->input['sub_asset_type'], $calc->getTier());
        $knockouts->accessMaxLoanSizeFullDoc($calc->isSelfDec(), $calc->getCommisionIncGST($rates, 'actual'), $calc->getMaxAllowableNAFFullDoc(), $calc->getNaf());
        $knockouts->assessTierCResidenceRestrictions($calc->getTier(), $this->input['property_owner'], $this->input['residential_status']);
        $knockouts->assessDepositRulesTierBC($calc->getTier(), $calc->getDepositPercentage(), $calc->getResidenceDetailed());

        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $rates = $calc->getRates();

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['actual']['base-rate'],
                'Customer Rate' => $rates['actual']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['base-rate'], 'actual'),
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'actual'),
                'Bank Fees' => $calc->getTotalActualLenderFee(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => static::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer-rate'], 'base'),
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'base'),
                'Bank Fees' => $calc->getTotalActualLenderFee(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => $rates['max']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer-rate'], 'max'),
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'max'),
                'Bank Fees' => $calc->getTotalActualLenderFee(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $calc->getTotalActualLenderFee() - static::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
