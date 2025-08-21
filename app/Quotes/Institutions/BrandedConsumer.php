<?php

declare(strict_types=1);

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\BrandedConsumer\Calculations;
use App\Quotes\Institutions\BrandedConsumer\Definitions;
use App\Quotes\Institutions\BrandedConsumer\Exceptions\BrandedConsumerQuoteException;
use App\Quotes\Institutions\BrandedConsumer\KnockOuts;

class BrandedConsumer extends Institution implements Definitions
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

            [$actual, $base, $maximum] = $calc->rates();

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $actual['baseRate'],
                'Customer Rate' => $actual['customerRate'],
                'Term in Months' => $calc->actualTerm(),
                'Monthly Payment' => $calc->monthlyPayment($actual['customerRate']),
                'Commission Inc GST' => $calc->actualCommissionIncGst(),
                'Bank Fees' => $calc->totalActualLenderFees(),
                'Broker Fee' => $calc->actualBrokerFee(),
                'NAF' => $calc->naf(),
                'Balloon' => 0,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => self::RISK_FEE,
                'PPSR Fee' => self::PPSR_FEE,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $base['baseRate'],
                'Customer Rate' => $base['customerRate'],
                'Term in Months' => $calc->actualTerm(),
                'Monthly Payment' => $calc->monthlyPayment($base['customerRate']),
                'Commission Inc GST' => 0,
                'Bank Fees' => $calc->totalActualLenderFees(),
                'Broker Fee' => $calc->actualBrokerFee(),
                'NAF' => $calc->naf(),
                'Balloon' => 0,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $maximum['baseRate'],
                'Customer Rate' => $maximum['customerRate'],
                'Term in Months' => $calc->actualTerm(),
                'Monthly Payment' => $calc->monthlyPayment($maximum['customerRate']),
                'Commission Inc GST' => $calc->maximumCommissionIncGst(),
                'Bank Fees' => $calc->totalActualLenderFees(),
                'Broker Fee' => $calc->actualBrokerFee(),
                'NAF' => $calc->naf(),
                'Balloon' => 0,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $calc->comparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR_FEE,
                'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => self::RISK_FEE,
            ];

            return $output;
        } catch (BrandedConsumerQuoteException $e) {
            $output['quotable'] = 'No';

            return $output;
        }
    }
}
