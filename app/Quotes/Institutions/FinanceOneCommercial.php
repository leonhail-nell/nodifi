<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\FinanceOneCommercial\Calculations;
use App\Quotes\Institutions\FinanceOneCommercial\Definitions;
use App\Quotes\Institutions\FinanceOneCommercial\KnockOuts;

class FinanceOneCommercial extends Institution implements Definitions
{
    public static function name(): string
    {
        return 'Finance One';
    }

    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $knockouts->assessMinimumLend($calc->getNaf());
        $knockouts->assessCommercialOnly($this->input['loan_product']);
        $knockouts->assessMaxLoanAmount($calc->getNafBeforeFees(), $calc->maxLoanAmountRules());
        $knockouts->assessStartUpABN($this->input['abn_registered_term'], $calc->depositPercentage(), $calc->isPlusProduct());
        $knockouts->assessTotalLoanAmount($calc->getNaf(), $calc->maxLoanAmountRules(), $calc->isPlusProduct(), $calc->getMaxLoanPlus());
        $knockouts->assessTermKnockout($calc->getMaxTermBasedOnAge());
        $knockouts->assessLTVKnockout($this->input['asset_type'], $calc->getLTVOffRetail(), static::MAX_ALLOWABLE_LTV);
        $knockouts->assessEquipmentKnockout($this->input['sub_asset_type']);
        $knockouts->assessSaleBuyBackKnockout($this->input['vendor_type'], $this->input['sub_asset_type']);
        $knockouts->assessSelfDec($this->input['business_income_verification_method'], $calc->isPlusProduct(), $calc->incomeVerification());

        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $calc->calculateVariables();

            $rates = $calc->getRates();

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['actual']['base-rate'],
                'Customer Rate' => round($rates['actual']['customer-rate'], 2),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment('actual', $rates['actual']['base-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('actual'),
                'Bank Fees' => $calc->getBankFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $calc->getMonthlyAccountFee(),
                'Risk Fee' => $calc->getRiskFee(),
                'PPSR Fee' => 0,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment('base', $rates['base']['customer-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('base'),
                'Bank Fees' => $calc->getBankFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $calc->getMonthlyAccountFee(),
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => round($rates['max']['customer-rate'], 2),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment('max', $rates['max']['base-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('max'),
                'Bank Fees' => $calc->getBankFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $calc->getMonthlyAccountFee(),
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
