<?php

declare(strict_types=1);

namespace App\Quotes\Institutions;

use App\Quotes\Enums\PaymentRateType;
use App\Quotes\Institutions\MoneyTechCommercial\Calculations;
use App\Quotes\Institutions\MoneyTechCommercial\Definitions;
use App\Quotes\Institutions\MoneyTechCommercial\Exceptions\MoneyTechCommercialQuoteException;
use App\Quotes\Institutions\MoneyTechCommercial\KnockOuts;

class MoneyTechCommercial extends Institution implements Definitions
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

            $actualPayment = $calc->paymentDetails(PaymentRateType::Actual);
            $basePayment = $calc->paymentDetails(PaymentRateType::Base);
            $maxPayment = $calc->paymentDetails(PaymentRateType::Max);

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $actualPayment->baseRate,
                'Customer Rate' => $actualPayment->customerRate,
                'Term in Months' => $actualPayment->termInMonths,
                'Monthly Payment' => $actualPayment->monthlyPayment,
                'Commission Inc GST' => $actualPayment->commissionIncGst,
                'Bank Fees' => $actualPayment->bankFees,
                'Broker Fee' => $actualPayment->brokerFees,
                'NAF' => $actualPayment->naf,
                'Balloon' => $actualPayment->balloon,
                'Account Fee' => $actualPayment->accountFee,
                'Risk Fee' => $actualPayment->riskFee,
                'PPSR Fee' => $actualPayment->ppsrFee,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $basePayment->baseRate,
                'Customer Rate' => $basePayment->customerRate,
                'Term in Months' => $basePayment->termInMonths,
                'Monthly Payment' => $basePayment->monthlyPayment,
                'Commission Inc GST' => $basePayment->commissionIncGst,
                'Bank Fees' => $basePayment->bankFees,
                'Broker Fee' => $basePayment->brokerFees,
                'NAF' => $basePayment->naf,
                'Balloon' => $basePayment->balloon,
                'Account Fee' => $basePayment->accountFee,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $maxPayment->baseRate,
                'Customer Rate' => $maxPayment->customerRate,
                'Term in Months' => $maxPayment->termInMonths,
                'Monthly Payment' => $maxPayment->monthlyPayment,
                'Commission Inc GST' => $maxPayment->commissionIncGst,
                'Bank Fees' => $maxPayment->bankFees,
                'Broker Fee' => $maxPayment->brokerFees,
                'NAF' => $maxPayment->naf,
                'Balloon' => $maxPayment->balloon,
                'Account Fee' => $maxPayment->accountFee,
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR_FEE,
                'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => self::RISK_FEE,
            ];

            return $output;
        } catch (MoneyTechCommercialQuoteException $e) {
            $output['quotable'] = 'No';

            return $output;
        }
    }
}
