<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\AlexBank\Calculations;
use App\Quotes\Institutions\AlexBank\KnockOut;
use App\Quotes\Models\QuoteLender;

class AlexBank
{
    const LENDER_FEE = 295;

    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 0;

    const MAX_ALLOWABLE_RESIDUAL = 0;

    const MAX_ALLOWABLE_LTV = 120;

    const RATE_ADD_ONS = [
        'green vehicle discount' => -1.0,
        '6 and 7 year term loading' => 2.5,
    ];

    protected $name = 'Alex Bank';

    protected $logo = 'lender-logo-alexbank';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();
        $this->constants['lender_fee'] = self::LENDER_FEE;
        $this->constants['ppsr'] = self::PPSR;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['max_allowable_residual'] = self::MAX_ALLOWABLE_RESIDUAL;
        $this->constants['max_allowable_ltv'] = self::MAX_ALLOWABLE_LTV;
        $this->constants['rateAddOns'] = self::RATE_ADD_ONS;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $calc = new Calculations($this->input, $this->constants);
        $knockouts = new KnockOut();

        $knockouts->assessAssetAge($calc->getActualTerm());
        $knockouts->assessLoanUsage($this->input['loan_product']);
        $knockouts->assessLTV($calc->getLTVApplicable(), $this->constants['max_allowable_ltv']);
        $knockouts->assessAssetClass($this->input['asset_type'], $this->input['sub_asset_type']);
        $knockouts->assessMinLoanSize($this->input['amount_required']);
        $knockouts->assessMaxLoanSize($calc->getNAF());
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessDealerOnly($this->input['vendor_type']);
        $knockouts->assessEmployment($this->input['term_current_employment'], $this->input['employment_type']);
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);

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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['base-rate']),
                'Commission Inc GST' => $rates['actual']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['base-rate']),
                'Commission Inc GST' => $rates['base']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getActualResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => $rates['max']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['base-rate']),
                'Commission Inc GST' => $rates['max']['commission-inc-gst'],
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getActualResidualAmount(),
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
