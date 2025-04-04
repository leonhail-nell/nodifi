<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\SelfcoLeasing\Calculations;
use App\Quotes\Institutions\SelfcoLeasing\KnockOuts;
use App\Quotes\Models\QuoteLender;

class SelfcoLeasing
{
    const CHATTEL_MORTGAGE_LENDER_FEE = 495;

    const PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE = 745;

    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 8;

    const MINIMUM_BROKER_FEE = 0;

    const MAX_ALLOWABLE_LTV = 115;

    const REFERENCE_RATE_LOADINGS = [
        'Non Property Owner' => 1.25,
        'Asset > 20 years EOT' => 5,
        'Private Sales' => 1,
        'Sale/Hireback' => 2,
        'Asset > 15 Years EOT' => 2,
        'Asset > 10 years EOT' => 1,
        'ABN & GST < 24 months' => 3,
        'Loan Term under 24 months' => 1,
        'Loan Term > 60 months' => 1.25,
        'Prime Movers' => 1,
    ];

    const BROKERAGE_LOADINGS = [
        '0.00' => [],
        '0.50' => [],
        '1.00' => [],
        '1.50' => [],
        '2.00' => [],
        '2.50' => [],
        '3.00' => [],
        '3.50' => [],
        '4.00' => [],
        '4.50' => [],
        '5.00' => [],
        '5.50' => [],
        '6.00' => [],
        '6.50' => [],
        '7.00' => [],
        '7.50' => [],
        '8.00' => [],
    ];

    const MULTIPLIER_RATES = [
        '5.50' => 0.50,
        '6.00' => 0.50,
        '6.50' => 1.00,
        '7.00' => 1.00,
        '7.50' => 1.50,
        '8.00' => 1.50,
    ];

    protected $name = 'Selfco Leasing';

    protected $logo = 'lender-logo-selfco';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['ppsr'] = self::PPSR;
        $this->constants['chattel_mortgage'] = self::CHATTEL_MORTGAGE_LENDER_FEE;
        $this->constants['private_sale_lease_back_chattel_mortgage'] = self::PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constants['max_allowable_ltv'] = self::MAX_ALLOWABLE_LTV;
        $this->constants['referenceRateLoadings'] = self::REFERENCE_RATE_LOADINGS;
        $this->constants['brokerageLoadings'] = self::BROKERAGE_LOADINGS;
        $this->constants['multiplierRates'] = self::MULTIPLIER_RATES;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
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
        $knockouts->assessLtv($this->input['asset_type'], $calc->getLtvOffRetail(), $calc->getMaxAllowableLtv());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessCreditScore($this->input['credit_score_range'] ?: 0, $calc->getNaf());
        $knockouts->assessAcceptableTermKnockout($calc->getFinalAcceptableTerm());
        $knockouts->assessNafBasedOnProfile($calc->getNaf(), $calc->getMaxLend());
        $knockouts->assesAssetTypeKnockout($calc->getAssetCategories());
        $knockouts->assesProfileKnockout($calc->tierCalc());
        $knockouts->assessNoDoc($this->input['business_income_verification_method'], $calc->isPropertyOwner());

        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = $this->logo;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $rates = $calc->getRates();

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['actual']['base-rate'],
                'Customer Rate' => round($rates['actual']['customer-rate'], 2),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment('actual', $rates['actual']['base-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('actual'),
                'Bank Fees' => $calc->getTotalLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment('base', $rates['base']['base-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('base'),
                'Bank Fees' => $calc->getTotalLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => round($rates['max']['customer-rate'], 2),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment('max', $rates['max']['base-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('max'),
                'Bank Fees' => $calc->getTotalLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => $this->constants['monthly_account_fee'],
                'setup_risk_fee' => $calc->getTotalLenderFees() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
