<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\FirstMac\Calculations;
use App\Quotes\Institutions\FirstMac\Definitions;
use App\Quotes\Institutions\FirstMac\KnockOuts;

class FirstMac extends Institution implements Definitions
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
        $knockouts = new KnockOuts($variables);

        /*
         * Assess Knockouts
         * */

        // Term
        $knockouts->assessTerm($variables->getRequestActualTerm());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessEmployment(InputHelper::checkInputValue($this->input, 'term_current_employment'), $this->input['term_current_employment'], $this->input['employment_type'], $this->input['term_previous_employment'], $this->input['gap_between_jobs']);
        $knockouts->assessLTV($this->input['asset_type'], $this->input['retail_value'], $this->input['trade_value'], $variables->getLTVoffRetail(), static::MAX_ALLOWABLE_LTV);
        $knockouts->assessSaleBuyBack($this->input['vendor_type']);
        $knockouts->assessMaxLoanSize($variables->getNAF(), $variables->getMaxAllowableNAF());
        $knockouts->assessAssetKnockout($this->input['asset_type']);
        $knockouts->assessLoanType($this->input['loan_product']);
        $knockouts->assessMaxVehicleAge($this->input->securityAge());
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessNegativeEquity($variables->getNegativeEquity());
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);
        $knockouts->assesMinimumLoanAmount();

        if ($knockouts->proceed()) {
            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $variables->getConsumerBaseRate(),
                'Customer Rate' => $variables->getActualRate(),
                'Term in Months' => $variables->getRequestActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($variables->getActualRate()),
                'Commission Inc GST' => $variables->getComissionIncGST(),
                'Bank Fees' => $variables->getTotalActualFees(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => static::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $variables->getConsumerBaseRate(),
                'Customer Rate' => $variables->getConsumerBaseRate(),
                'Term in Months' => $variables->getRequestActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($variables->getConsumerBaseRate()),
                'Commission Inc GST' => 0,
                'Bank Fees' => $variables->getTotalActualFees(),
                'Broker Fee' => $variables->maximumBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $variables->getConsumerBaseRate(),
                'Customer Rate' => $this->input->isAssetBroker() ? $variables->getConsumerMaxRate() : $variables->getConsumerBaseRate(),
                'Term in Months' => $variables->getRequestActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($variables->getConsumerMaxRate()),
                'Commission Inc GST' => $variables->getComissionIncGST('max'),
                'Bank Fees' => $variables->getTotalActualFees(),
                'Broker Fee' => $variables->maximumBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $variables->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => self::RISK_FEE,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
