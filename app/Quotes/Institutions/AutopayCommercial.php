<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\AutopayCommercial\Calculations;
use App\Quotes\Institutions\AutopayCommercial\Definitions;
use App\Quotes\Institutions\AutopayCommercial\KnockOuts;

class AutopayCommercial extends Institution implements Definitions
{
    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $knockouts->assessMinimumLend($calc->getNaf());
        $knockouts->assessLoanType($this->input['loan_product']);
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessAgeOfAsset($actualTerm = $calc->getActualTerm());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessTotalLoanAmount($calc->getNaf(), $calc->getMaxLend());
        $knockouts->assessLtv($calc->getLtvOffRetail(), self::MAX_ALLOWABLE_LTV);
        $knockouts->assessAgeAndTier($this->input['credit_score_range'], $this->input->applicantAge());
        $knockouts->assessSaleType($this->input['vendor_type']);
        $knockouts->assessAcceptableAssets($this->input['asset_type']);
        $knockouts->assessFullLiteDoc($this->input['business_income_verification_method'], $this->input['abn_registered_term']);
        $knockouts->assessSelfDeclaration($calc->isSelfDeclaration(), $this->input['business_income_verification_method']);

        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $baseRate = $calc->getBaseRate(),
                'Customer Rate' => $customerRate = $calc->getCustomerRate(),
                'Term in Months' => $actualTerm,
                'Monthly Payment' => $calc->getMonthlyPayment($customerRate),
                'Commission Inc GST' => $calc->getCommissionIncGST(),
                'Bank Fees' => $lenderFee = $calc->lenderFee(),
                'Broker Fee' => $actualBrokerFee = $calc->getActualBrokerFee(),
                'NAF' => $naf = $calc->getNaf(),
                'Balloon' => $residualAmount = $calc->getActualResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $baseRate,
                'Customer Rate' => $baseRate,
                'Term in Months' => $actualTerm,
                'Monthly Payment' => $calc->getMonthlyPayment($baseRate),
                'Commission Inc GST' => 0,
                'Bank Fees' => $lenderFee,
                'Broker Fee' => $actualBrokerFee,
                'NAF' => $naf,
                'Balloon' => $residualAmount,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $baseRate,
                'Customer Rate' => $maxRate = $calc->getMaxRate(),
                'Term in Months' => $actualTerm,
                'Monthly Payment' => $calc->getMonthlyPayment($maxRate),
                'Commission Inc GST' => $calc->getMaxBrokerage(),
                'Bank Fees' => $lenderFee,
                'Broker Fee' => $actualBrokerFee,
                'NAF' => $naf,
                'Balloon' => $residualAmount,
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $lenderFee - static::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
