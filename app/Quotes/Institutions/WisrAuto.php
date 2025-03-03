<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\WisrAuto\Calculations;
use App\Quotes\Institutions\WisrAuto\KnockOuts;
use App\Quotes\Models\QuoteLender;

class WisrAuto
{
    protected $name = 'Wisr Auto';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();
        // Lender Sheet Constants

        $this->input['client_age'] = (int) (InputHelper::getClientAge($this->input));

        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';

        $this->input['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? (float) ($this->input['customer_discount_rate']) : 0;

        $this->constants['requested_broker_fee'] = (float) ($this->input['requested_broker_fee']);
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = 'lender-logo-wisr';
        $output['supportingDocs'] = ['Please check with lender.'];

        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            // dd($output);
            return $output;
        }

        $calc = new Calculations($this->input, $this->constants);
        $knockouts = new KnockOuts();

        /*
            * Assess Knockouts
            * */
        // Term
        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assessLoanUsage($this->input['loan_product']);
        $knockouts->assessLTV($calc->getMaxAllowableLTV(), $calc->getLTVApplicable());
        $knockouts->assessAssetType($this->input['asset_type'], $this->input['sub_asset_type']);
        $knockouts->assessMinLoanSize($this->input['amount_required']);
        $knockouts->assessMaxLoanSize($calc->getNAF(), $calc->getMaxLend());
        $knockouts->assessCreditScore($calc->getRateRow());
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);

        if ($knockouts->proceed()) {
            $actual_monthly_payment = $calc->getCustomerRate('actual'); // actual and max are the same
            $base_monthly_payment = $calc->getCustomerRate('base');
            $max_monthly_payment = $calc->getCustomerRate('max');

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $calc->base_rate,
                'Customer Rate' => $actual_monthly_payment,
                'Term in Months' => $calc->actual_term,
                'Monthly Payment' => $calc->getMonthlyPayment($actual_monthly_payment),
                'Commission Inc GST' => $calc->getCommissionIncGST('actual'),
                'Bank Fees' => $calc->total_actual_fee,
                'Broker Fee' => $calc->actual_broker_fee,
                'NAF' => $calc->naf,
                'Balloon' => $calc->residual_amount,
                'Account Fee' => $calc->getMonthlyAccountFee(),
                'Risk Fee' => 0,
                'PPSR Fee' => Calculations::ppsr,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $calc->base_rate,
                'Customer Rate' => $base_monthly_payment,
                'Term in Months' => $calc->actual_term,
                'Monthly Payment' => $calc->getMonthlyPayment($base_monthly_payment),
                'Commission Inc GST' => $calc->getCommissionIncGST('base'),
                'Bank Fees' => $calc->total_actual_fee,
                'Broker Fee' => $calc->actual_broker_fee,
                'NAF' => $calc->naf,
                'Balloon' => $calc->residual_amount,
                'Account Fee' => $calc->getMonthlyAccountFee(),
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $calc->base_rate,
                'Customer Rate' => $max_monthly_payment,
                'Term in Months' => $calc->actual_term,
                'Monthly Payment' => $calc->getMonthlyPayment($max_monthly_payment),
                'Commission Inc GST' => $calc->getCommissionIncGST('max'),
                'Bank Fees' => $calc->total_actual_fee,
                'Broker Fee' => $calc->actual_broker_fee,
                'NAF' => $calc->naf,
                'Balloon' => $calc->residual_amount,
                'Account Fee' => $calc->getMonthlyAccountFee(),
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $calc->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => Calculations::ppsr,
                'monthly_account_fee' => $calc->getMonthlyAccountFee(),
                'setup_risk_fee' => $calc->total_actual_fee - Calculations::ppsr,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // print_r($knockouts->summary());
        // die();

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
