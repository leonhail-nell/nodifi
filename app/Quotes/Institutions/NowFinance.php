<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\NowFinance\Calculations;
use App\Quotes\Institutions\NowFinance\KnockOut;
use App\Quotes\Models\QuoteLender;

class NowFinance
{
    const MINIMUM_BROKER_FEE = 0;

    const LENDER_FEE = 495;

    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 0;

    protected $name = 'Now Finance';

    protected $logo = 'lender-logo-now-finance';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constants['lender_fee'] = self::LENDER_FEE;
        $this->constants['ppsr'] = self::PPSR;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
        $this->constants['is_asset_broker'] = InputHelper::isAssetBroker($this->input);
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
        $knockouts->assessEmployment($this->input['term_current_employment'], $this->input['employment_type']);
        $knockouts->assessLTV($calc->getLTV(), $calc->getMaxLVR());
        $knockouts->assessType($calc->getAssetType());
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessLoanProduct($this->input['loan_product']);
        $knockouts->assessMaxLoanSize($calc->getNAF(), $calc->getMaxLoanAmount());
        $knockouts->assessMinLoanSize($calc->getNAF(), $calc->getMinimumLoanAmount());
        $knockouts->assessSaleBuyBack($this->input['vendor_type']);
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assessAgeEOT($this->constants['vehicle_age'], $calc->getMaxAgeEOT());
        $knockouts->assessAgeSOT($this->constants['vehicle_age'], $calc->getMaxAgeSOT());
        $knockouts->assessMinLoanTerm($calc->getActualTerm(), $calc->getNAF());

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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['customer-rate']),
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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer-rate']),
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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer-rate']),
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
