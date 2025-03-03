<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\WisrPL\Calculations;
use App\Quotes\Institutions\WisrPL\KnockOuts;
use App\Quotes\Models\QuoteLender;

class WisrPL
{
    const RISK_FEE = 0;

    const MONTHLY_ACCOUNT_FEE = 0;

    const MINIMUM_BROKER_FEE = 0;

    const PPSR = 0;

    protected $name = 'Wisr';

    protected $logo = 'lender-logo-wisr';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['risk_fee'] = self::RISK_FEE;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->input['term_previous_employment'] = (isset($this->input['term_previous_employment'])) ? $this->input['term_previous_employment'] : 0;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $calc = new Calculations($this->input, $this->constants);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $knockouts->assessLoanUsage($this->input['loan_product']);
        $knockouts->assessMinLoanSize($calc->getNAF());
        $knockouts->assessMaxLoanSize($calc->getNAF(), $calc->getCardedMaxNafFees());
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessEmployment($this->input['term_current_employment'], $this->input['term_previous_employment']);
        $knockouts->assessCreditScore2($calc->getRow());

        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = $this->logo;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $rates = $calc->getRates($calc->getCardedRateNAFFees());

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['actual']['base_rate'],
                'Customer Rate' => $rates['actual']['customer_rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['customer_rate'], $this->constants['monthly_account_fee']),
                'Commission Inc GST' => $calc->getBrokeragePayableInGST(),
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => 0,
                'Account Fee' => $this->constants['monthly_account_fee'],
                'Risk Fee' => self::RISK_FEE,
                'PPSR Fee' => 0,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base_rate'],
                'Customer Rate' => $rates['base']['customer_rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer_rate'], $this->constants['monthly_account_fee']),
                'Commission Inc GST' => $calc->getBrokeragePayableInGST(),
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => 0,
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base_rate'],
                'Customer Rate' => $rates['max']['customer_rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer_rate'], $this->constants['monthly_account_fee']),
                'Commission Inc GST' => $calc->getBrokeragePayableInGST(),
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => 0,
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $calc->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => $this->constants['monthly_account_fee'],
                'setup_risk_fee' => $calc->getTotalActualFees() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
