<?php

namespace App\Quotes\Institutions;

use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\FlexiCommercial\Calculations;
use App\Quotes\Institutions\FlexiCommercial\KnockOuts;
use App\Quotes\Models\QuoteLender;

class FlexiCommercial
{
    const CHATTEL_MORTGAGE_LENDER_FEE = 495;

    const PRIVATE_SALE_LEASE_BACK_CHATTEL_MORTGAGE_FEE = 745;

    const PPSR = 0;

    const MONTHLY_ACCOUNT_FEE = 0;

    const MAXIMUM_BROKER_FEE = 0;

    const MINIMUM_BROKER_FEE = 0;

    const MAX_ALLOWABLE_LTV = 180;

    const MAX_TERM_PRIMARY = 84;

    const MAX_TERM_SECONDARY_TERTIARY = 60;

    const MAX_AGE_END_TERM_PRIMARY = 20;

    const MAX_AGE_END_TERM_TRAILERS = 30;

    const PAYMENT_TERMS = 1;

    const MAX_TERM_FLEXIASSIST = 60;

    protected $name = 'Flexi Commercial';

    protected $logo = 'lender-logo-flexicomm';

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
        $this->constants['max_allowable_ltv'] = self::MAX_ALLOWABLE_LTV;
        $this->constants['max_term_primary'] = self::MAX_TERM_PRIMARY;
        $this->constants['max_term_secondary_tertiary'] = self::MAX_TERM_SECONDARY_TERTIARY;
        $this->constants['max_age_end_term_primary'] = self::MAX_AGE_END_TERM_PRIMARY;
        $this->constants['max_age_end_term_trailers'] = self::MAX_AGE_END_TERM_TRAILERS;
        $this->constants['payment_terms'] = self::PAYMENT_TERMS;
        $this->constants['vehicle_age'] = InputHelper::getVehicleAge($this->input);
        $this->constants['max_term_flexiassist'] = self::MAX_TERM_FLEXIASSIST;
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
        $knockouts->assessMinimumLend($this->input['amount_required']);
        $knockouts->assessLoanType($this->input['loan_product']);
        $knockouts->assessPrivateSales($calc->getRateChartSelection(), $this->input['vendor_type']);
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessLowDocLoans($this->input, $calc->getNaf(), $calc->getRateChartSelection(), $calc->getDepositPercentage());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assesAssetTypeKnockout($calc->getRateChartSelection());
        $knockouts->assesSecondaryTertiaryAssets($this->input['vehicle_condition'], $calc->getRateChartSelection());
        $knockouts->assessTotalLoanAmount($this->input['amount_required']);
        $knockouts->assessTermKnockout($calc->getAdjustedAcceptableTerm());
        $knockouts->assessLtv($this->input['asset_type'], $calc->getLtvOffRetail(), $calc->getMaxAllowableLtv());
        $knockouts->assessGST($this->input['gst_registered_term'], $calc->getNaf(), $calc->getRateChartSelection());
        $knockouts->assessMotorVehicleMaxNaf($this->input['asset_type'], $this->input['amount_required']);

        $output = [];
        $output['name'] = $this->name;
        $output['logoClass'] = $this->logo;
        $output['supportingDocs'] = ['Please check with lender.'];

        $output['quotable'] = 'No';

        if ($knockouts->proceed() || $calc->flexiAssistDealRule($knockouts->summary()) == 'Yes') {
            $output['quotable'] = 'Yes';
        }

        if ($output['quotable'] == 'Yes') {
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
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
