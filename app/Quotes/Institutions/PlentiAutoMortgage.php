<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\PlentiAutoMortgage\Calculations;
use App\Quotes\Institutions\PlentiAutoMortgage\Definitions;
use App\Quotes\Institutions\PlentiAutoMortgage\KnockOuts;

class PlentiAutoMortgage extends Institution implements Definitions
{
    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOuts();

        // /**
        //  * Assess Knockouts
        //  */
        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assesscreditHistory($this->input['credit_history']);
        $knockouts->assessEmployment($calc->getEmploymentRequirements());
        $knockouts->assessLTVKnockout($calc->getMaxAllowableLTV(), $calc->getLTV());
        $knockouts->assessAssetType($this->input['asset_type'], $this->input['sub_asset_type']);
        $knockouts->assessBrokerType($this->input->isAssetBroker());
        $knockouts->assessMaxLoanSize($calc->getNAF(), $calc->getMaxAllowableLend());
        $knockouts->assessMinLoanSize($this->input['amount_required']);
        $knockouts->assessSaleBuyBack($this->input['vendor_type']);
        $knockouts->assessTier3($calc->getAssetType(), $calc->getTier());
        $knockouts->assessTier($this->input['loan_product'], $calc->getApplicableTier(), $calc->getTier(), $calc->getRateColumn());
        $knockouts->assessClientAge($this->input->applicantAge());
        $knockouts->assessConsumerOnly($this->input['loan_product']);
        $knockouts->assessCreditScoreAndAssetType($this->input['credit_score_range'], $this->input['asset_type']);
        $knockouts->assessMaxNegativeEquity($calc->getNegativeEquity());

        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $calc->getWritingRate(),
                'Customer Rate' => $calc->getWritingRate(),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment(),
                'Commission Inc GST' => 0,
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => static::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $calc->getWritingRate(),
                'Customer Rate' => $calc->getWritingRate(),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment(),
                'Commission Inc GST' => 0,
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $calc->getWritingRate(),
                'Customer Rate' => $calc->getWritingRate(),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment(),
                'Commission Inc GST' => 0,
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
