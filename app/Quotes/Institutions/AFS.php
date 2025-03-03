<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\AFS\KnockOuts;
use App\Quotes\Institutions\AFS\Variables;
use App\Quotes\Models\QuoteLender;

class AFS
{
    /*
     *  AFSv2 SHEET CONSTANTS
     * */

    const ESTABLISHMENT_FEE = 495; // currency - $

    const PPSR = 9.85; // currency - $

    const CREDIT_SEARCH_FEE = 7.75; // currency - $

    const MONTHLY_ACCOUNT_FEE = 15; // currency - $

    const MINIMUM_BROKER_FEE = 0; // currency - $

    const MAX_ALLOWABLE_LTV_NAF = 1.8; // percent

    const MAX_ALLOWABLE_LTV_ASSET_ONLY = 1.8; // percent

    /*
     * INPUTS SHEET CONSTANTS
     * */

    const REQUESTED_BROKER_FEE = 2500; // currency - $

    const REQUESTED_WRITING_RATE = 0.15; // percent

    const MAX_AGE_AT_EOT = 15; // Years

    const RATE_LOADINGS = 0; // percent

    const APPLICABLE_COMISSION_SCALE = 1; // percent

    protected $name = 'AFS';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();
        // Lender Sheet Constants
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->constants['lender_establishment'] = self::ESTABLISHMENT_FEE;
        $this->constants['ppsr'] = self::PPSR;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constants['credit_search_fee'] = self::CREDIT_SEARCH_FEE;
        $this->constants['max_allowable_ltv_naf'] = self::MAX_ALLOWABLE_LTV_NAF;
        $this->constants['max_allowable_ltv_asset_only'] = self::MAX_ALLOWABLE_LTV_ASSET_ONLY;
        // Input Sheet Constants
        $this->constants['requested_broker_fee'] = (float) ($this->input['requested_broker_fee']);
        $this->constants['requested_writing_rate'] = (float) ($this->input['requested_writing_rate']) / 100;
        $this->constants['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? (float) ($this->input['customer_discount_rate']) / 100 : 0;
        //        $this->constants['requested_broker_fee']       = 1000;
        //        $this->constants['requested_writing_rate']     = 0.1345;
        $this->constants['max_age_at_eot'] = self::MAX_AGE_AT_EOT;
        $this->constants['rate_loadings'] = self::RATE_LOADINGS;
        $this->constants['applicable_comission_scale'] = self::APPLICABLE_COMISSION_SCALE;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = 'lender-logo-afs';
        $output['supportingDocs'] = ['Please check with lender.'];

        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            // dd($output);
            return $output;
        }

        $variables = new Variables($this->input, $this->constants);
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
            //            dd($rates);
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

        // dd($knockouts->summary(),$output);
        return $output;
    }
}
