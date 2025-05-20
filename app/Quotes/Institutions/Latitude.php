<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Latitude\Calculations;
use App\Quotes\Institutions\Latitude\Definitions;
use App\Quotes\Institutions\Latitude\KnockOuts;

class Latitude extends Institution implements Definitions
{
    public function getOutput()
    {
        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            return $output;
        }

        $variables = new Calculations($this->input);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $knockouts->assessTerm($variables->getActualTerm());
        $knockouts->assessLoanUsage($this->input['loan_product']);
        $knockouts->assessLTV($variables->getAssetCategory(), $variables->getVehiclePurchasePrice(), $variables->getRetailCarValue(), $variables->getApplicableLTV(), static::MAX_ALLOWABLE_LTV);
        $knockouts->assessPreviousBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessAssetType($this->input['asset_type']);
        $knockouts->assessAssetAge($variables->getActualTerm());
        $knockouts->assessMaxLoanSize($variables->getNAF());
        $knockouts->assessMinLoanSize($variables->getNAF(), $variables->getAssetCategory());
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessVendorType($this->input['vendor_type']);
        $knockouts->assessAssetValue($variables->getRetailCarValue());

        if ($knockouts->proceed()) {
            $rates = $variables->getAPR();

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['base']['rate'],
                'Customer Rate' => $rates['actual']['rate'],
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($rates['actual']['rate']),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['actual']['naf_rate']),
                'Bank Fees' => $variables->getTotalActualFee(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidual(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['rate'],
                'Customer Rate' => $rates['base']['rate'],
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($rates['base']['rate']),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['base']['naf_rate']),
                'Bank Fees' => $variables->getTotalActualFee(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidual(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['base']['rate'],
                'Customer Rate' => $rates['max']['rate'],
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($rates['max']['rate']),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['max']['naf_rate']),
                'Bank Fees' => $variables->getTotalActualFee(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidual(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $variables->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $variables->getTotalActualFee() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
