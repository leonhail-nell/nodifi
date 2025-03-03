<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Pepper\Calculations;
use App\Quotes\Institutions\Pepper\KnockOuts;
use App\Quotes\Models\QuoteLender;

class Pepper
{
    const LENDER_ESTABLISHMENT_FEE = 499;

    const PRIVATE_SALE_FEE = 600;

    const PPSR = 6;

    const MONTHLY_ACCOUNT_FEE = 0;

    const MAXIMUM_BROKER_FEE = 1500;

    protected $name = 'Pepper';

    protected $logo = 'lender-logo-pepper';

    protected $model;

    protected $constants;

    public function __construct(protected $input)
    {
        $this->model = QuoteLender::where('name', $this->name)->first();

        $this->constants['ppsr'] = self::PPSR;
        $this->constants['lender_establishment_fee'] = self::LENDER_ESTABLISHMENT_FEE;
        $this->constants['private_sale_fee'] = self::PRIVATE_SALE_FEE;
        $this->constants['monthly_account_fee'] = self::MONTHLY_ACCOUNT_FEE;
        $this->constants['maximum_broker_fee'] = self::MAXIMUM_BROKER_FEE;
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
        $rates = $calc->getRates();

        $knockouts->assessTerm($calc->getActualTerm());
        $knockouts->assessCommercialOnly($this->input['loan_product']);
        $knockouts->assessPreviousBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessMaxLoanSizeIfSelfDec($calc->isSelfDec(), $calc->getNaf(), $calc->getCommisionIncGST($rates, 'actual'), $calc->getMaxAllowableNAF());
        $knockouts->assessRefinance($this->input['vendor_type']);
        $knockouts->assessLtv($this->input['asset_type'], $calc->getRetailGlassesValue(), $calc->getLTVApplicable(), $calc->getMaxAllowableLTV());
        $knockouts->assessUnacceptableAssets($this->input['sub_asset_type'], $calc->isMarine());
        $knockouts->assessFastTrackAbn($calc->isSelfDec(), $this->input['abn_registered_term']);
        $knockouts->assessPrivateSale($this->input['vendor_type'], $calc->getAssetCategory());
        $knockouts->assessTierCAsset($calc->getTier(), $calc->getAssetCategory());
        $knockouts->accessCaravansTierAandBOnly($this->input['sub_asset_type'], $calc->getTier());
        $knockouts->accessMaxLoanSizeFullDoc($calc->isSelfDec(), $calc->getCommisionIncGST($rates, 'actual'), $calc->getMaxAllowableNAFFullDoc(), $calc->getNaf());
        $knockouts->assessTierCResidenceRestrictions($calc->getTier(), $this->input['property_owner'], $this->input['residential_status']);
        $knockouts->assessDepositRulesTierBC($calc->getTier(), $calc->getDepositPercentage(), $calc->getResidenceDetailed());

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
                'Monthly Payment' => $calc->getMonthlyPayment($rates['actual']['base-rate'], 'actual'),
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'actual'),
                'Bank Fees' => $calc->getTotalActualLenderFee(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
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
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'base'),
                'Bank Fees' => $calc->getTotalActualLenderFee(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];
            $output['max_rate_payment'] = [
                'Base Rate' => $rates['max']['base-rate'],
                'Customer Rate' => $rates['max']['customer-rate'],
                'Term in Months' => $calc->getActualTerm(),
                'Monthly Payment' => $calc->getMonthlyPayment($rates['max']['customer-rate'], 'max'),
                'Commission Inc GST' => $calc->getCommisionIncGST($rates, 'max'),
                'Bank Fees' => $calc->getTotalActualLenderFee(),
                'Broker Fee' => $calc->getActualBrokerFee(),
                'NAF' => $calc->getNaf(),
                'Balloon' => $calc->getResidualAmount(),
                'Account Fee' => $this->constants['monthly_account_fee'],
            ];

            $output['variables'] = [
                'ppsr' => self::PPSR,
                'monthly_account_fee' => $this->constants['monthly_account_fee'],
                'setup_risk_fee' => $calc->getTotalActualLenderFee() - self::PPSR,
            ];
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
