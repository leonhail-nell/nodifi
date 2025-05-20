<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\LibertyCommercial\Calculations;
use App\Quotes\Institutions\LibertyCommercial\Definitions;
use App\Quotes\Institutions\LibertyCommercial\KnockOuts;

class LibertyCommercial extends Institution implements Definitions
{
    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assessCommercialOnly($this->input['loan_product']);
        $knockouts->assessPreviousBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessMaxLoanSize($calc->getNaf(), $calc->getMaxAllowableNaf());
        $knockouts->assessDoesntQualify($calc->getTier());
        $knockouts->assessLtv($calc->getRetailGlassesValue(), $this->input['asset_type'], $calc->getMaxAllowableLtv(), $calc->getLtvApplicable());
        $knockouts->assessAcceptableAssets($this->input['asset_type']);
        $knockouts->assessNafNonGST($calc->getNaf(), $this->input['gst_registered_term']);
        $knockouts->assessLtvBRenters($calc->getRetailGlassesValue(), $calc->getDeposit(), $calc->getTier());
        $knockouts->assessLtvCRenters($calc->getRetailGlassesValue(), $calc->getDeposit(), $calc->getTier());
        $knockouts->assessLowDocNonHomeowners($calc->isSelfDec(), $this->input['residential_status'], $this->input['property_owner'], $calc->getDeposit());
        $knockouts->assessNoDocRules($this->input['business_income_verification_method'], $calc->getTier());
        $knockouts->assessVendorType($this->input['vendor_type']);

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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['customer-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('actual'),
                'Bank Fees' => $calc->getTotalActualLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => $calc->getEQFee(),
                'PPSR Fee' => static::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('base'),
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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('max'),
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

        return $output;
    }
}
