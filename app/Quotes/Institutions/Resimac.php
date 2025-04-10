<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Resimac\Calculations;
use App\Quotes\Institutions\Resimac\KnockOuts;
use App\Quotes\Models\QuoteLender;

class Resimac
{
    /*
     *  Resimac SHEET CONSTANTS
     *
     */

    const CONSUMER_FEE = 495; // lender fee

    const PPSR = 12; // currency - $

    const PRIVATE_SALE_LEASE_BACK = 200;

    const MONTHLY_ACCOUNT_FEE = 4.95; // currency - $

    const MINIMUM_BROKER_FEE = 0; // currency - $

    const MAX_ALLOWABLE_LTV = 130; // percent

    const MAX_ALLOWABLE_RESIDUAL = 0;

    const MAX_RATE_LOADING = 4;

    const RATE_LOADINGS = [
        'Private Sale' => 2.0,
        'Asset Age > 15yrs EOT' => 2.0,
        'Prime Mover' => 2.0,
        'Classic Cars' => 2.0,
    ];

    const RATE_DISCOUNTS = [
        'EV Discount' => -0.1,
        'Premium Plus' => -0.5,
    ];

    protected $name = 'Resimac';

    protected $model;

    protected $constant;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();
        // Lender Sheet Constants

        // dd($this->input);
        $this->input['client_age'] = (int) (InputHelper::getClientAge($this->input));
        $this->input['nvic'] = (isset($this->input['nvic'])) ? $this->input['nvic'] : '';
        $this->constant['consumer_fee'] = self::CONSUMER_FEE;
        $this->constant['ppsr'] = self::PPSR;
        $this->constant['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constant['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constant['max_allowable_ltv'] = self::MAX_ALLOWABLE_LTV;
        $this->constant['private_sale_lease'] = self::PRIVATE_SALE_LEASE_BACK;
        $this->constant['requested_broker_fee'] = (float) ($this->input['requested_broker_fee']);
        $this->constant['requested_writing_rate'] = (float) ($this->input['requested_writing_rate']);
        $this->constant['customer_discount_rate'] = (isset($this->input['customer_discount_rate'])) ? (float) ($this->input['customer_discount_rate']) : 0;
        $this->constant['max_rate_loading'] = self::MAX_RATE_LOADING;
        $this->constant['rate_loadings'] = self::RATE_LOADINGS;
        $this->constant['rate_discounts'] = self::RATE_DISCOUNTS;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = 'lender-logo-resimac';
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
        $knockouts->assessLTVKnockout();
        $knockouts->assessTerm();
        $knockouts->assessLoanUsage();
        $knockouts->assessLoanMinimum();
        $knockouts->assesMaxLoanRules();
        $knockouts->assessCustomKnockout();
        $knockouts->assetDepositRules();
        $knockouts->assesCreditHistoryandBankruptcy();
        $knockouts->assesAssetKnockOut();
        $knockouts->assessCreditScore();
        $knockouts->assessPrimeMoverPropertyOwner();

        if ($knockouts->proceed()) {
            $actual_base_rate = $variables->getActualBaseRate();
            $base_rate = $variables->getBaseRate();
            $writing_rate = $variables->getActualWritingRate();
            $actual_term = $variables->getActualTerm();
            $naf = $variables->getNAF();
            $residual = $variables->getActualResidualAmount();
            $total_broker_fee = $variables->getActualBrokerFee();
            $bank_fee = $variables->getTotalActualFee();
            $max_base_customer_rate = $variables->getMaxBaseCustomerRate();
            $max_customer_rate = $variables->getMaxEarnRateAllowed();
            $max_monthly = $variables->getMaxRateMonthlyPaymentCalc() + $this->constant['monthly_account_fee'];
            $actual_monthly = $variables->getActualMonthlyPayment() + $this->constant['monthly_account_fee'];

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $actual_base_rate,
                'Customer Rate' => $variables->getCustomerRates($actual_monthly, 'actual'),
                'Term in Months' => $actual_term,
                'Monthly Payment' => $actual_monthly,
                'Commission Inc GST' => $variables->getCommissionIncGST('actual'),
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
                'Monthly Payment' => $variables->getMonthlyPayment($base_rate),
                'Commission Inc GST' => $variables->getCommissionIncGST('base'),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $total_broker_fee,
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $max_base_customer_rate,
                'Customer Rate' => $variables->getCustomerRates($max_monthly, 'max'),
                'Term in Months' => $actual_term,
                'Monthly Payment' => $max_monthly,
                'Commission Inc GST' => $variables->getCommissionIncGST('max'),
                'Bank Fees' => $bank_fee,
                'Broker Fee' => $variables->getMaximumBrokerFee(),
                'NAF' => $naf,
                'Balloon' => $residual,
                'Account Fee' => self::MONTHLY_ACCOUNT_FEE,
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
