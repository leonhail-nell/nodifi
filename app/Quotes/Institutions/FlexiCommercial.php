<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\FlexiCommercial\Calculations;
use App\Quotes\Institutions\FlexiCommercial\Definitions;
use App\Quotes\Institutions\FlexiCommercial\KnockOuts;

class FlexiCommercial extends Institution implements Definitions
{
    public function getOutput()
    {
        $calc = new Calculations($this->input);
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
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
                'Risk Fee' => 0,
                'PPSR Fee' => static::PPSR,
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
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
                'Account Fee' => static::MONTHLY_ACCOUNT_FEE,
            ];

            $output['variables'] = [
                'ppsr' => static::PPSR,
                'monthly_account_fee' => static::MONTHLY_ACCOUNT_FEE,
                'setup_risk_fee' => $calc->getTotalActualFees() - static::PPSR,
            ];
        }

        return $output;
    }
}
