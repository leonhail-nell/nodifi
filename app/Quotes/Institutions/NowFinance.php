<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\NowFinance\Calculations;
use App\Quotes\Institutions\NowFinance\Definitions;
use App\Quotes\Institutions\NowFinance\KnockOut;

class NowFinance extends Institution implements Definitions
{
    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOut();

        // /**
        //  * Assess Knockouts
        //  */
        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessEmployment($this->input['term_current_employment'], $this->input['employment_type']);
        $knockouts->assessLTV($calc->getLTV(), $calc->getMaxLVR());
        $knockouts->assessType($calc->getAssetType());
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessLoanProduct($this->input['loan_product']);
        $knockouts->assessMaxLoanSize($calc->getNAF(), $calc->getMaxLoanAmount());
        $knockouts->assessMinLoanSize($calc->getNAF(), $calc->getMinimumLoanAmount());
        $knockouts->assessSaleBuyBack($this->input['vendor_type']);
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessAgeEOT($this->input->securityAge(), $calc->getMaxAgeEOT());
        $knockouts->assessAgeSOT($this->input->securityAge(), $calc->getMaxAgeSOT());
        $knockouts->assessMinLoanTerm($calc->getActualTerm(), $calc->getNAF());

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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['customer-rate']),
                'Commission Inc GST' => $rates['actual']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => static::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer-rate']),
                'Commission Inc GST' => $rates['base']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => $rates['max']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer-rate']),
                'Commission Inc GST' => $rates['max']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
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
