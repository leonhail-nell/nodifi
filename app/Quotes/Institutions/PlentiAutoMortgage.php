<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\PlentiAutoMortgage\Calculations;
use App\Quotes\Institutions\PlentiAutoMortgage\KnockOuts;
use App\Quotes\Models\QuoteLender;

class PlentiAutoMortgage
{
    const MONTHLY_ACCOUNT_FEE = 9.90;

    const PPSR = 0;

    const RATE_LOADINGS = [
        'caravanNonAssetBacked' => .75,
        'motorbike' => 1.0,
        'assetAgeEot15years' => 2.0,
        'sevenYearTerm' => .5,
        'electricVehicleDiscount' => -.50,
    ];

    protected $name = 'Plenti Auto Mortgage';

    protected $logo = 'lender-logo-plenti';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
        $this->constants['ppsr'] = self::PPSR;
        $this->constants['client_age'] = (int) (InputHelper::getClientAge($this->input));
        $this->constants['rateLoadings'] = self::RATE_LOADINGS;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getOutput()
    {
        $calc = new Calculations($this->input, $this->constants);
        $knockouts = new KnockOuts();

        // /**
        //  * Assess Knockouts
        //  */
        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assesscreditHistory($this->input['credit_history']);
        $knockouts->assessEmployment($calc->getEmploymentRequirements());
        $knockouts->assessLTVKnockout($calc->getMaxAllowableLTV(), $calc->getLTV());
        $knockouts->assessAssetType($this->input['asset_type'], $this->input['sub_asset_type']);
        $knockouts->assessBrokerType($this->input['asset_broker']);
        $knockouts->assessMaxLoanSize($calc->getNAF(), $calc->getMaxAllowableLend());
        $knockouts->assessMinLoanSize($this->input['amount_required']);
        $knockouts->assessSaleBuyBack($this->input['vendor_type']);
        $knockouts->assessTier3($calc->getAssetType(), $calc->getTier());
        $knockouts->assessTier($this->input['loan_product'], $calc->getApplicableTier(), $calc->getTier(), $calc->getRateColumn());
        $knockouts->assessClientAge($this->constants['client_age']);
        $knockouts->assessConsumerOnly($this->input['loan_product']);
        $knockouts->assessCreditScoreAndAssetType($this->input['credit_score_range'], $this->input['asset_type']);
        $knockouts->assessMaxNegativeEquity($calc->getNegativeEquity());

        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = $this->logo;
        $output['supportingDocs'] = ['Please check with lender.'];

        if ($knockouts->proceed()) {
            $output['quotable'] = 'Yes';
            $output['actual_payment'] = [
                'Base Rate' => $calc->getWritingRate(),
                'Customer Rate' => $calc->getWritingRate(),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment(),
                'Commission Inc GST' => 0,
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
                'Risk Fee' => 0,
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $calc->getWritingRate(),
                'Customer Rate' => $calc->getWritingRate(),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment(),
                'Commission Inc GST' => 0,
                'Bank Fees' => $calc->getTotalActualFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNAF(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $calc->getWritingRate(),
                'Customer Rate' => $calc->getWritingRate(),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment(),
                'Commission Inc GST' => 0,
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
