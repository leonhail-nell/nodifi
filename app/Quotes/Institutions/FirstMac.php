<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\FirstMac\Calculations;
use App\Quotes\Institutions\FirstMac\KnockOuts;
use App\Quotes\Models\QuoteLender;

class FirstMac
{
    /*
     *  First Mac v2 SHEET CONSTANTS
     * */

    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 8;

    const MINIMUM_BROKER_FEE = 0;

    const MAXIMUM_BROKER_FEE = 1210;

    const MAX_ALLOWABLE_LTV = 1.3;

    protected $name = 'First Mac';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();
        // Lender Sheet Constants
        $this->input['term_previous_employment'] = (isset($this->input['term_previous_employment'])) ? $this->input['term_previous_employment'] : '';
        $this->input['gap_between_jobs'] = (isset($this->input['gap_between_jobs'])) ? $this->input['gap_between_jobs'] : '';
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->constants['carloan_est_fee'] = ($this->input['vendor_type'] == 'Private Sale') ? 500 : 400;
        $this->constants['ppsr'] = self::PPSR;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constants['maximum_broker_fee'] = self::MAXIMUM_BROKER_FEE;
        $this->constants['max_allowable_ltv'] = self::MAX_ALLOWABLE_LTV;
        $this->constants['requested_broker_fee'] = (float) ($this->input['requested_broker_fee']);
        $this->constants['requested_writing_rate'] = (float) ($this->input['requested_writing_rate']);
        $this->constants['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? (float) ($this->input['customer_discount_rate']) : 0;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $output = [];
        $output['name'] = $this->model->name;
        $output['logoClass'] = $this->model->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            // dd($output);
            return $output;
        }

        $variables = new Calculations($this->input, $this->constants);
        $knockouts = new KnockOuts();

        /*
         * Assess Knockouts
         * */

        // Term
        $knockouts->assessTerm($variables->getRequestActualTerm());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessEmployment(InputHelper::checkInputValue($this->input, 'term_current_employment'), $this->input['term_current_employment'], $this->input['employment_type'], $this->input['term_previous_employment'], $this->input['gap_between_jobs']);
        $knockouts->assessLTV($this->input['asset_type'], $this->input['retail_value'], $this->input['trade_value'], $variables->getLTVoffRetail(), $this->constants['max_allowable_ltv']);
        $knockouts->assessSaleBuyBack($this->input['vendor_type']);
        $knockouts->assessMaxLoanSize($variables->getNAF(), $variables->getMaxAllowableNAF());
        $knockouts->assessAssetKnockout($this->input['asset_type']);
        $knockouts->assessLoanType($this->input['loan_product']);
        $knockouts->assessMaxVehicleAge($this->constants['vehicle_age']);
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessNegativeEquity($variables->getNegativeEquity());
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);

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
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $variables->getConsumerBaseRate(),
                'Customer Rate' => $variables->getConsumerBaseRate(),
                'Term in Months' => $variables->getRequestActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($variables->getConsumerBaseRate()),
                'Commission Inc GST' => 0,
                'Bank Fees' => $variables->getTotalActualFees(),
                'Broker Fee' => self::MAXIMUM_BROKER_FEE,
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidualAmount(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $variables->getConsumerBaseRate(),
                'Customer Rate' => ($this->input['asset_broker'] == 'Yes') ? $variables->getConsumerMaxRate() : $variables->getConsumerBaseRate(),
                'Term in Months' => $variables->getRequestActualTerm(),
                'Monthly Payment' => $variables->getMonthlyPayment($variables->getConsumerMaxRate()),
                'Commission Inc GST' => $variables->getComissionIncGST('max'),
                'Bank Fees' => $variables->getTotalActualFees(),
                'Broker Fee' => self::MAXIMUM_BROKER_FEE,
                'NAF' => $variables->getNAF(),
                'Balloon' => $variables->getActualResidualAmount(),
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $variables->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => self::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $variables->getTotalActualFees() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
