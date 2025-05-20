<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Morris\Calculations;
use App\Quotes\Institutions\Morris\Definitions;
use App\Quotes\Institutions\Morris\KnockOuts;

class Morris extends Institution implements Definitions
{
    public static function name(): string
    {
        return 'Morris Finance';
    }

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
        $knockouts = new KnockOuts($this->input, $variables->getProductTable());

        /*
        * Assess Knockouts
        */

        // Term
        $knockouts->assessLoanUsage();
        $knockouts->assessProductOk();
        $knockouts->assessLoanAmount();

        if ($knockouts->proceed()) {
            $base_rate = $variables->getBaseRate();
            $earn_rates = $variables->getEarnRates($base_rate);
            $writing_rate = $variables->getWritingRate($earn_rates, $base_rate);
            $actual_term = $variables->getActualTerm();
            $bank_fee = $variables->getTotalActualFees();
            $total_broker_fee = $variables->getActualBrokerFee();
            $naf = $variables->getNAF();
            $residual = $variables->getActualResidualAmount();
            $max_rate_based_naf = $variables->getMaxRateBasedNAF(16, $base_rate);
            $actual_brokerage_ex_gst = $variables->getActualBrokerageEXGST($earn_rates, $writing_rate) * 1.1;
            $actual_customer_rate = $variables->getActualCustomerRate($writing_rate);

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $base_rate,
                'Customer Rate' => $actual_customer_rate,
                'Term in Months' => $actual_term,
                'Monthly Payment' => $variables->getMonthlyPayment($actual_customer_rate, 'actual'),
                'Commission Inc GST' => $variables->getCommissionIncGST('actual', $actual_brokerage_ex_gst),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $total_broker_fee,
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => static::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $base_rate,
                'Customer Rate' => $base_rate,
                'Term in Months' => $actual_term,
                'Monthly Payment' => $variables->getMonthlyPayment($base_rate, 'base'),
                'Commission Inc GST' => $variables->getCommissionIncGST('base'),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $total_broker_fee,
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $base_rate,
                'Customer Rate' => round($max_rate_based_naf, 2),
                'Term in Months' => $actual_term,
                'Monthly Payment' => $variables->getMonthlyPayment($max_rate_based_naf, 'max'),
                'Commission Inc GST' => $variables->getCommissionIncGST('max'),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $total_broker_fee,
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $variables->getTotalActualFees() - static::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
