<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\AFS\Definitions;
use App\Quotes\Institutions\AFS\KnockOuts;
use App\Quotes\Institutions\AFS\Variables;

class AFS extends Institution implements Definitions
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

        $variables = new Variables($this->input);
        $knockouts = new KnockOuts();

        /*
         * Assess Knockouts
         * */

        // Term
        $knockouts->assessTerms($variables->getAcceptableTerm());
        // LTV
        $knockouts->assessLTV($this->input['retail_value'], self::MAX_ALLOWABLE_LTV_NAF, $variables->getLTVRetailOffNAF());
        // Commerical Fast Track
        $knockouts->assessCommercialFastTrack($this->input['loan_product'], $this->input['abn_registered_term'], $this->input['residential_status'], $this->input['vehicle_purchase_price'],
            $this->input['deposit'], $this->input['credit_history'], $this->input['gst_registered_term'], $this->input['business_income_verification_method'],
            $variables->getNAF(), $this->input['property_owner']);
        // Credit Score
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        // Bankrupt
        $knockouts->assessBrankrupt($this->input['loan_product'], $this->input['previous_bankrupt']);
        // Min Loan Size
        $knockouts->assessMinLoanSize($variables->getApplicableRiskBucket(), $variables->getNAF());
        // Max Loan Size
        $knockouts->assessMaxLoanSize($variables->getNAF(), $variables->getMaxAllowedNAF());
        // Asset Type
        $knockouts->assessAssetType($this->input['asset_type'], $this->input['sub_asset_type']);
        // Refinance
        $knockouts->assessRefinanceAndSaleBuyBack($this->input['vendor_type']);
        // Commercial Asset Type
        $knockouts->assessCommercialAssetType($this->input['loan_product'], $this->input['asset_type']);

        if ($knockouts->proceed()) {
            $rates = $variables->getFinalRates();
            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $variables->getActualBaseRate($rates) * 100,
                'Customer Rate' => $variables->getActualCustomerRate($rates) * 100,
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($variables->getActualCustomerRate($rates)),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['actual']['naf'], 'actual'),
                'Bank Fees' => $variables->getTotalActualLenderFees(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getResidualAmount(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => self::CREDIT_SEARCH_FEE,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['apr'] * 100,
                'Customer Rate' => $rates['base']['apr'] * 100,
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($rates['base']['apr']),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['base']['naf'], 'base'),
                'Bank Fees' => $variables->getTotalActualLenderFees(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getResidualAmount(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['base']['apr'] * 100,
                'Customer Rate' => $variables->getMaxCustomerRate($rates),
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($rates['max']['apr']),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['max']['naf'], 'max'),
                'Bank Fees' => $variables->getTotalActualLenderFees(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getResidualAmount(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $variables->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $variables->getTotalActualLenderFees() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
