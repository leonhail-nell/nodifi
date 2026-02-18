<?php

declare(strict_types=1);

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\AzoraConsumer\Calculations;
use App\Quotes\Institutions\AzoraConsumer\Definitions;
use App\Quotes\Institutions\AzoraConsumer\Exceptions\AzoraConsumerQuoteException;
use App\Quotes\Institutions\AzoraConsumer\KnockOuts;

class AzoraConsumer extends Institution implements Definitions
{
    public function getOutput()
    {
        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        try {
            $calc = new Calculations($this->input);
            $knockouts = new KnockOuts($this->input, $calc);

            if (! $knockouts->proceed()) {
                $output['quotable'] = 'No';

                return $output;
            }

            $customerRates = $calc->getCustomerRates();
            $commissions = $calc->getCommissionIncGST();
            $repayments = $calc->getMonthlyPayment();

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rate = $calc->getBaseRate(),
                'Customer Rate' => $customerRates['actual'],
                'Term in Months' => $actualTerm = $calc->getActualTerm(),
                'Monthly Payment' => $repayments['actual'],
                'Commission Inc GST' => $commissions['actual'],
                'Bank Fees' => self::LENDER_FEE,
                'Broker Fee' => $actualBrokerFee = $calc->getActualBrokerFee(),
                'NAF' => $naf = $calc->getNaf(),
                'Balloon' => self::ACTUAL_RESIDUAL_AMOUNT,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => $riskFee = $calc->getRiskFee(),
                'PPSR Fee' => self::PPSR_FEE,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rate,
                'Customer Rate' => $customerRates['base'],
                'Term in Months' => $actualTerm,
                'Monthly Payment' => $repayments['base'],
                'Commission Inc GST' => $commissions['base'],
                'Bank Fees' => self::LENDER_FEE,
                'Broker Fee' => $actualBrokerFee,
                'NAF' => $naf,
                'Balloon' => self::ACTUAL_RESIDUAL_AMOUNT,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rate,
                'Customer Rate' => $customerRates['max'],
                'Term in Months' => $actualTerm,
                'Monthly Payment' => $repayments['max'],
                'Commission Inc GST' => $commissions['max'],
                'Bank Fees' => self::LENDER_FEE,
                'Broker Fee' => $actualBrokerFee,
                'NAF' => $naf,
                'Balloon' => self::ACTUAL_RESIDUAL_AMOUNT,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $calc->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR_FEE,
                'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $riskFee,
            ];

            return $output;
        } catch (AzoraConsumerQuoteException $e) {
            $output['quotable'] = 'No';

            return $output;
        }
    }
}
