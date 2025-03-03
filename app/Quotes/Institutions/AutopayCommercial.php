<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\AutopayCommercial\Calculations;
use App\Quotes\Institutions\AutopayCommercial\KnockOuts;
use App\Quotes\Models\QuoteLender;

class AutopayCommercial
{
    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 12.50;

    const MAXIMUM_BROKER_FEE = 1490;

    const MINIMUM_TERM = 36;

    const PAYMENT_TERMS = 0;

    const MAX_ALLOWABLE_LTV = 130;

    protected $name = 'Autopay Commercial';

    protected $logo = 'lender-logo-moneyme-autopay';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['ppsr'] = self::PPSR;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['maximum_broker_fee'] = self::MAXIMUM_BROKER_FEE;
        $this->constants['minimum_term'] = self::MINIMUM_TERM;
        $this->constants['payment_terms'] = self::PAYMENT_TERMS;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
        $this->constants['client_age'] = (int) (InputHelper::getClientAge($this->input));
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
        $knockouts->assessMinimumLend($calc->getNaf());
        $knockouts->assessLoanType($this->input['loan_product']);
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessAgeOfAsset($actualTerm = $calc->getActualTerm());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessTotalLoanAmount($calc->getNaf(), $calc->getMaxLend());
        $knockouts->assessLtv($calc->getLtvOffRetail(), self::MAX_ALLOWABLE_LTV);
        $knockouts->assessAgeAndTier($this->input['credit_score_range'], $this->constants['client_age']);
        $knockouts->assessSaleType($this->input['vendor_type']);
        $knockouts->assessAcceptableAssets($this->input['asset_type']);
        $knockouts->assessFullLiteDoc($this->input['business_income_verification_method'], $this->input['abn_registered_term']);
        $knockouts->assessSelfDeclaration($calc->isSelfDeclaration(), $this->input['business_income_verification_method']);

        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = $this->logo;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $baseRate = $calc->getBaseRate(),
                'Customer Rate' => $customerRate = $calc->getCustomerRate(),
                'Term in Months' => $actualTerm,
                'Monthly Payment' => $calc->getMonthlyPayment($customerRate),
                'Commission Inc GST' => $calc->getCommissionIncGST(),
                'Bank Fees' => $lenderFee = $calc->lenderFee(),
                'Broker Fee' => $actualBrokerFee = $calc->getActualBrokerFee(),
                'NAF' => $naf = $calc->getNaf(),
                'Balloon' => $residualAmount = $calc->getActualResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $baseRate,
                'Customer Rate' => $baseRate,
                'Term in Months' => $actualTerm,
                'Monthly Payment' => $calc->getMonthlyPayment($baseRate),
                'Commission Inc GST' => 0,
                'Bank Fees' => $lenderFee,
                'Broker Fee' => $actualBrokerFee,
                'NAF' => $naf,
                'Balloon' => $residualAmount,
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $baseRate,
                'Customer Rate' => $maxRate = $calc->getMaxRate(),
                'Term in Months' => $actualTerm,
                'Monthly Payment' => $calc->getMonthlyPayment($maxRate),
                'Commission Inc GST' => $calc->getMaxBrokerage(),
                'Bank Fees' => $lenderFee,
                'Broker Fee' => $actualBrokerFee,
                'NAF' => $naf,
                'Balloon' => $residualAmount,
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => $this->constants['monthly_account_fee'],
                'setup_risk_fee' => $lenderFee - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
