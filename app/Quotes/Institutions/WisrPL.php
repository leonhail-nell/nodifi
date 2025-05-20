<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\WisrPL\Calculations;
use App\Quotes\Institutions\WisrPL\Definitions;
use App\Quotes\Institutions\WisrPL\KnockOuts;

class WisrPL extends Institution implements Definitions
{
    public static function name(): string
    {
        return 'Wisr PL';
    }

    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $knockouts->assessLoanUsage($this->input['loan_product']);
        $knockouts->assessMinLoanSize($calc->getNAF());
        $knockouts->assessMaxLoanSize($calc->getNAF(), $calc->getCardedMaxNafFees());
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessEmployment($this->input['term_current_employment'], $this->input['term_previous_employment']);
        $knockouts->assessCreditScore2($calc->getRow());

        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $rates = $calc->getRates($calc->getCardedRateNAFFees());

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['actual']['base_rate'],
                'Customer Rate' => $rates['actual']['customer_rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['customer_rate']),
                'Commission Inc GST' => $calc->getBrokeragePayableInGST(),
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => 0,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => static::RISK_FEE,
                'PPSR Fee' => 0,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base_rate'],
                'Customer Rate' => $rates['base']['customer_rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer_rate']),
                'Commission Inc GST' => $calc->getBrokeragePayableInGST(),
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => 0,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base_rate'],
                'Customer Rate' => $rates['max']['customer_rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer_rate']),
                'Commission Inc GST' => $calc->getBrokeragePayableInGST(),
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => 0,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $calc->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $calc->getTotalActualFees() - static::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
