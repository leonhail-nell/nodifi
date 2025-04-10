<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\MetroConsumer\Calculations;
use App\Quotes\Institutions\MetroConsumer\KnockOut;
use App\Quotes\Models\QuoteLender;

class MetroConsumer
{
    const MIN_BROKER_FEE = 0;

    const MAX_BROKER_FEE = 1760;

    const PPSR = 6;

    const MONTHLY_ACCOUNT_FEE = 8.8;

    const RATE_ADD_ONS = [
        'Non property owner' => [
            'Tier 1' => 1.0,
            'Tier 2' => 1.5,
            'Tier 3' => 2.0,
        ],
        'Electric Vehicle' => -1.0,
    ];

    protected $name = 'Metro';

    protected $logo = 'lender-logo-metro';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['client_age'] = (int) (InputHelper::getClientAge($this->input));
        $this->constants['min_broker_fee'] = self::MIN_BROKER_FEE;
        $this->constants['max_broker_fee'] = self::MAX_BROKER_FEE;
        $this->constants['ppsr'] = self::PPSR;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
        $this->constants['rate_add_ons'] = self::RATE_ADD_ONS;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $calc = new Calculations($this->input, $this->constants);
        $knockouts = new KnockOut();

        // /**
        //  * Assess Knockouts
        //  */
        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessEmployment($this->input['employment_type'], $this->input['term_current_employment']);
        $knockouts->assessLTV($calc->getLTV(), $calc->getMaxAllowableLTV());
        $knockouts->assessAssetType($this->input['asset_type']);
        $knockouts->assessLoanType($this->input['loan_product']);
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessNegativeEquity($calc->getNegativeEquity());
        $knockouts->assessMinLoanSize($calc->getNAF());
        $knockouts->assessSaleAndBuyBack($this->input['vendor_type']);
        $knockouts->assessClientAge($this->constants['client_age']);
        $knockouts->assessCreditCutOff($this->input['credit_score_range']);
        $knockouts->assessMaxLoanSize($calc->getNAF(), $calc->getMaxLend());

        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = $this->logo;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $rates = $calc->getRates();

            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $rates['actual']['base-rate'],
                'Customer Rate' => $rates['actual']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['customer-rate'], 'actual'),
                'Commission Inc GST' => $rates['actual']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer-rate'], 'base'),
                'Commission Inc GST' => $rates['base']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => $rates['max']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer-rate'], 'max'),
                'Commission Inc GST' => $rates['max']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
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

        // dd($knockouts->summary(), $output);

        return $output;
    }
}
