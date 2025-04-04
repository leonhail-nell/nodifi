<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\LibertyCommercial\Calculations;
use App\Quotes\Institutions\LibertyCommercial\KnockOuts;
use App\Quotes\Models\QuoteLender;

class LibertyCommercial
{
    const LENDER_ESTABLISHMENT_FEE = 545;

    const PPSR = 8;

    const MONTHLY_ACCOUNT_FEE = 10;

    const MINIMUM_BROKER_FEE = 0;

    const MAX_AGE_EOT = 20;

    const MAXIMUM_RATE_ADDONS = [
        'A tiers' => 6,
        'Non A tiers' => 10,
    ];

    protected $name = 'Liberty Commercial';

    protected $logo = 'lender-logo-liberty';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['ppsr'] = self::PPSR;
        $this->constants['lender_establishment_fee'] = self::LENDER_ESTABLISHMENT_FEE;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['minimum_broker_fee'] = self::MINIMUM_BROKER_FEE;
        $this->constants['max_age_eot'] = self::MAX_AGE_EOT;
        $this->constants['maximumRateAddons'] = self::MAXIMUM_RATE_ADDONS;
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
        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assessCommercialOnly($this->input['loan_product']);
        $knockouts->assessPreviousBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessMaxLoanSize($calc->getNaf(), $calc->getMaxAllowableNaf());
        $knockouts->assessDoesntQualify($calc->getTier());
        $knockouts->assessLtv($calc->getRetailGlassesValue(), $this->input['asset_type'], $calc->getMaxAllowableLtv(), $calc->getLtvApplicable());
        $knockouts->assessAcceptableAssets($this->input['asset_type']);
        $knockouts->assessNafNonGST($calc->getNaf(), $this->input['gst_registered_term']);
        $knockouts->assessLtvBRenters($calc->getRetailGlassesValue(), $calc->getDeposit(), $calc->getTier());
        $knockouts->assessLtvCRenters($calc->getRetailGlassesValue(), $calc->getDeposit(), $calc->getTier());
        $knockouts->assessLowDocNonHomeowners($calc->isSelfDec(), $this->input['residential_status'], $this->input['property_owner'], $calc->getDeposit());
        $knockouts->assessNoDocRules($this->input['business_income_verification_method'], $calc->getTier());
        $knockouts->assessVendorType($this->input['vendor_type']);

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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['customer-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('actual'),
                'Bank Fees' => $calc->getTotalActualLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
                'Risk Fee' => $calc->getEQFee(),
                'PPSR Fee' => self::PPSR,
            ];
            $output['base_rate_payment'] = [
                'Base Rate' => $rates['base']['base-rate'],
                'Customer Rate' => $rates['base']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['base']['customer-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('base'),
                'Bank Fees' => $calc->getTotalActualLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => round($rates['max']['customer-rate'], 2),
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer-rate']),
                'Commission Inc GST' => $calc->getCommisionIncGST('max'),
                'Bank Fees' => $calc->getTotalActualLenderFees(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => $this->constants['monthly_account_fee'],
                'setup_risk_fee' => $calc->getTotalActualLenderFees() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
