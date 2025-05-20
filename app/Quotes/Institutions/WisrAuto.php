<?php

namespace App\Quotes\Institutions;

use App\Quotes\Data\Input;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\WisrAuto\Calculations;
use App\Quotes\Institutions\WisrAuto\Definitions;
use App\Quotes\Institutions\WisrAuto\KnockOuts;

class WisrAuto extends Institution implements Definitions
{
    public function __construct(protected Input $input)
    {
        parent::__construct($input);
        // Lender Sheet Constants

        $this->input['client_age'] = (int) (InputHelper::getClientAge($this->input));

        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';

        $this->input['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? (float) ($this->input['customer_discount_rate']) : 0;
    }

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

        $calc = new Calculations($this->input);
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => static::PPSR,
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];
            $output['comparison_rate'] = [
                'Customer Rate' => $calc->getComparisonRate(),
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $calc->total_actual_fee - static::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        return $output;
    }
}
