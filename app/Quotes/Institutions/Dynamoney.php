<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Dynamoney\Calculations;
use App\Quotes\Institutions\Dynamoney\KnockOuts;
use App\Quotes\Models\QuoteLender;

class Dynamoney
{
    const CHATTEL_MORTGAGE_LENDER_FEE = 495;

    const PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE = 790;

    const PPSR = 10;

    const MONTHLY_ACCOUNT_FEE = 0;

    const MAXIMUM_BROKER_FEE = 990;

    const MINIMUM_BROKER_FEE = 0;

    const PAYMENT_TERMS = 1;

    const MAX_BALLOON_PERCENTAGE = 30;

    const RATE_LOADINGS = [
        'Director Score < 500' => 2.0,
        'Private Sale' => 1.0,
        'Non-property owner' => 1.25,
        'ABN/GST age < 24 months' => 2.0,
        'Paid adverse' => 1.0,
    ];

    protected $name = 'Dynamoney';

    protected $logo = 'lender-logo-dynamoney';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['ppsr'] = self::PPSR;
        $this->constants['chattel_mortgage'] = self::CHATTEL_MORTGAGE_LENDER_FEE;
        $this->constants['private_sale_lease_back_chattel_mortgage'] = self::PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['maximum_broker_fee'] = self::MAXIMUM_BROKER_FEE;
        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constants['payment_terms'] = self::PAYMENT_TERMS;
        $this->constants['max_balloon_pecentage'] = self::MAX_BALLOON_PERCENTAGE;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
        $this->constants['rate_loadings'] = self::RATE_LOADINGS;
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
        $knockouts->assessLowDocLoans($this->input, $calc->getNaf(), $calc->getRateChartSelection(), $calc->getDepositPercentage(), $calc->isPropertyOwner());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assesAssetTypeAgeKnockout($calc->getActualTerm());
        $knockouts->assessTotalLoanAmount($calc->getNaf(), $calc->getMaxNafFullDoc());
        $knockouts->assessLtv($calc->getLtvOffRetail(), $calc->getMaxAllowableLtv());
        $knockouts->assessUsedAssetKnockout($this->input['sub_asset_type'], $this->input['vehicle_condition']);
        $knockouts->assessFullDoc($this->input['business_income_verification_method'], $this->input['credit_score_range'] ?: 0, $calc->getDepositPercentage());
        $knockouts->assessFullDocABN($this->input['business_income_verification_method'], $this->input['abn_registered_term'], $this->input['gst_registered_term'], $this->input['asset_type']);
        $knockouts->assessAssetAndPropertyOwner($this->input['asset_type'], $calc->isPropertyOwner());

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
                'Bank Fees' => $calc->getTotalActualFees(),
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
                'Bank Fees' => $calc->getTotalActualFees(),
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
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => $this->constants['monthly_account_fee'],
                'setup_risk_fee' => $calc->getTotalActualFees() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
