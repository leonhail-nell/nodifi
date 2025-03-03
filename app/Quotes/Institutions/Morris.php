<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Morris\Calculations;
use App\Quotes\Institutions\Morris\KnockOuts;
use App\Quotes\Models\QuoteLender;

class Morris
{
    const MIN_BROKER_FEE = 0;

    const MAX_BROKER_FEE = 0;

    const PPSR = 55;

    const MONTHLY_ACCOUNT_FEE = 0;

    const RESIDUAL_TABLE = [
        'Streamline and Primary' => [
            '12' => 50, '24' => 50, '36' => 50, '48' => 40, '60' => 30, '>60' => 0,
        ],
        'Prem and Prem Plus' => [
            '12' => 30, '24' => 30, '36' => 30, '48' => 30, '60' => 30, '>60' => 0,
        ],
    ];

    const LENDER_FEE_TABLE = [
        '75000' => 595, '100000' => 795, '125000' => 1095, '175000' => 1345,
    ];

    protected $name = 'Morris';

    protected $model;

    protected $constant;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();
        // Lender Sheet Constants

        // $input['requested_writing_rate'] = 30;
        // $input['date_of_birth'] = '2010-10-20';
        // $input['gst_registered_term'] = 11.37;
        // $input['abn_registered_term'] = 11.35;
        // dd($input);
        $this->input['client_age'] = (int) (InputHelper::getClientAge($this->input));
        $this->constant['ppsr'] = self::PPSR;
        $this->constant['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constant['lender_fee_table'] = self::LENDER_FEE_TABLE;
        $this->constant['residual_table'] = self::RESIDUAL_TABLE;
        $this->constant['minimum_broker_fee'] = self::MAX_BROKER_FEE;
        $this->constant['maximum_broker_fee'] = self::MAX_BROKER_FEE;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = 'lender-logo-morris';
        $output['supportingDocs'] = ['Please check with lender.'];

        $isConsumerUnsecured = InputHelper::isQuotableForPersonalLoan($this->input['loan_product']);

        if ($isConsumerUnsecured) {
            $output['quotable'] = 'No';

            // dd($output);
            return $output;
        }

        $knockouts = new KnockOuts($this->input, $this->constant);

        $variables = new Calculations($this->input, $this->constant);

        /*
        * Assess Knockouts
        */

        // Term
        $knockouts->assessLoanUsage();
        $knockouts->assessProductOk();
        $knockouts->assessLoanAmount();

        if ($knockouts->proceed()) {
            $base_rate = $variables->getBaseRate();
            $earn_rates = $variables->getEarnRates($base_rate);
            $writing_rate = $variables->getWritingRate($earn_rates, $base_rate);
            $actual_term = $variables->getActualTerm();
            $bank_fee = $variables->getTotalActualFees();
            $total_broker_fee = $variables->getActualBrokerFee();
            $naf = $variables->getNAF();
            $residual = $variables->getActualResidualAmount();
            $max_rate_based_naf = $variables->getMaxRateBasedNAF(16, $base_rate);
            $actual_brokerage_ex_gst = $variables->getActualBrokerageEXGST($earn_rates, $writing_rate) * 1.1;
            $actual_customer_rate = $variables->getActualCustomerRate($writing_rate);

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $base_rate,
                'Customer Rate' => $actual_customer_rate,
                'Term in Months' => $actual_term,
                'Monthly Payment' => $variables->getMonthlyPayment($actual_customer_rate, 'actual'),
                'Commission Inc GST' => $variables->getCommissionIncGST('actual', $actual_brokerage_ex_gst),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $total_broker_fee,
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $base_rate,
                'Customer Rate' => $base_rate,
                'Term in Months' => $actual_term,
                'Monthly Payment' => $variables->getMonthlyPayment($base_rate, 'base'),
                'Commission Inc GST' => $variables->getCommissionIncGST('base'),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $total_broker_fee,
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $base_rate,
                'Customer Rate' => round($max_rate_based_naf, 2),
                'Term in Months' => $actual_term,
                'Monthly Payment' => $variables->getMonthlyPayment($max_rate_based_naf, 'max'),
                'Commission Inc GST' => $variables->getCommissionIncGST('max'),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $total_broker_fee,
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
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
