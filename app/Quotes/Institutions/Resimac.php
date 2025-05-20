<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Resimac\Calculations;
use App\Quotes\Institutions\Resimac\Definitions;
use App\Quotes\Institutions\Resimac\KnockOuts;

class Resimac extends Institution implements Definitions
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
        $knockouts = new KnockOuts($this->input, $variables);

        /*
        * Assess Knockouts
        */

        // Term
        $knockouts->assessLTVKnockout();
        $knockouts->assessTerm();
        $knockouts->assessLoanUsage();
        $knockouts->assessLoanMinimum();
        $knockouts->assesMaxLoanRules();
        $knockouts->assessCustomKnockout();
        $knockouts->assetDepositRules();
        $knockouts->assesCreditHistoryandBankruptcy();
        $knockouts->assesAssetKnockOut();
        $knockouts->assessCreditScore();
        $knockouts->assessPrimeMoverPropertyOwner();

        if ($knockouts->proceed()) {
            $actual_base_rate = $variables->getActualBaseRate();
            $base_rate = $variables->getBaseRate();
            $writing_rate = $variables->getActualWritingRate();
            $actual_term = $variables->getActualTerm();
            $naf = $variables->getNAF();
            $residual = $variables->getActualResidualAmount();
            $total_broker_fee = $variables->getActualBrokerFee();
            $bank_fee = $variables->getTotalActualFee();
            $max_base_customer_rate = $variables->getMaxBaseCustomerRate();
            $max_customer_rate = $variables->getMaxEarnRateAllowed();
            $max_monthly = $variables->getMaxRateMonthlyPaymentCalc() + static::MONTHLY_ACCOUNT_FEE;
            $actual_monthly = $variables->getActualMonthlyPayment() + static::MONTHLY_ACCOUNT_FEE;

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $actual_base_rate,
                'Customer Rate' => $variables->getCustomerRates($actual_monthly, 'actual'),
                'Term in Months' => $actual_term,
                'Monthly Payment' => $actual_monthly,
                'Commission Inc GST' => $variables->getCommissionIncGST('actual'),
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
                'Monthly Payment' => $variables->getMonthlyPayment($base_rate),
                'Commission Inc GST' => $variables->getCommissionIncGST('base'),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $total_broker_fee,
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $max_base_customer_rate,
                'Customer Rate' => $variables->getCustomerRates($max_monthly, 'max'),
                'Term in Months' => $actual_term,
                'Monthly Payment' => $max_monthly,
                'Commission Inc GST' => $variables->getCommissionIncGST('max'),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $variables->getMaximumBrokerFee(),
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $variables->getTotalActualFee() - static::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
