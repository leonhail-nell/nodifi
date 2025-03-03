<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Latitude\Calculations;
use App\Quotes\Institutions\Latitude\KnockOuts;
use App\Quotes\Models\QuoteLender;

class Latitude
{
    /*
     *  Latitude E-Motors SHEET CONSTANTS
     * */

    const CONSUMER_FEE = 395; // currency - $

    const PPSR = 8.00; // currency - $

    const MONTHLY_ACCOUNT_FEE = 13; // currency - $

    const MINIMUM_BROKER_FEE = 0; // currency - $

    const MAX_ALLOWABLE_LTV = 1.8; // percent

    const MAX_RESIDUAL = 0; // Max Allowable Residual

    protected $name = 'Latitude';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();
        // Lender Sheet Constants
        $this->input['client_age'] = (int) (InputHelper::getClientAge($this->input));
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->constants['consumer_fee'] = self::CONSUMER_FEE;
        $this->constants['ppsr'] = self::PPSR;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constants['max_allowable_ltv'] = self::MAX_ALLOWABLE_LTV;
        $this->constants['max_residual'] = self::MAX_RESIDUAL;
        $this->constants['requested_broker_fee'] = (float) ($this->input['requested_broker_fee']);
        $this->constants['requested_writing_rate'] = (float) ($this->input['requested_writing_rate']);
        $this->constants['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? (float) ($this->input['customer_discount_rate']) : 0;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = 'lender-logo-latitude';
        $output['supportingDocs'] = ['Please check with lender.'];

        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            // dd($output);
            return $output;
        }

        $variables = new Calculations($this->input, $this->constants);
        $knockouts = new KnockOuts();
        // dd($this->inputs);

        /**
         * Assess Knockouts
         */
        $knockouts->assessTerm($variables->getActualTerm());
        $knockouts->assessLoanUsage($this->input['loan_product']);
        $knockouts->assessLTV($variables->getAssetCategory(), $variables->getVehiclePurchasePrice(), $variables->getRetailCarValue(), $variables->getApplicableLTV(), $this->constants['max_allowable_ltv']);
        $knockouts->assessPreviousBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessAssetType($this->input['asset_type']);
        $knockouts->assessAssetAge($variables->getActualTerm());
        $knockouts->assessMaxLoanSize($variables->getNAF());
        $knockouts->assessMinLoanSize($variables->getNAF(), $variables->getAssetCategory());
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessVendorType($this->input['vendor_type']);
        $knockouts->assessAssetValue($variables->getRetailCarValue());

        if ($knockouts->proceed()) {
            $rates = $variables->getAPR();

            //    dd($rates);
            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['base']['rate'],
                'Customer Rate' => $rates['actual']['rate'],
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($rates['actual']['rate']),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['actual']['naf_rate']),
                'Bank Fees' => $variables->getTotalActualFee(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidual(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['rate'],
                'Customer Rate' => $rates['base']['rate'],
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($rates['base']['rate']),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['base']['naf_rate']),
                'Bank Fees' => $variables->getTotalActualFee(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidual(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['base']['rate'],
                'Customer Rate' => $rates['max']['rate'],
                'Term in Months' => $variables->getActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($rates['max']['rate']),
                'Commission Inc GST' => $variables->getComissionIncGST($rates['max']['naf_rate']),
                'Bank Fees' => $variables->getTotalActualFee(),
                'Broker Fee' => $variables->getActualBrokerFee(),
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidual(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $variables->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $variables->getTotalActualFee() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
