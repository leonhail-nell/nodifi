<?php

namespace App\Quotes\Institutions;

use App\Quotes\Institutions\Dynamoney\Calculations;
use App\Quotes\Institutions\Dynamoney\Definitions;
use App\Quotes\Institutions\Dynamoney\KnockOuts;

class Dynamoney extends Institution implements Definitions
{
    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOuts();

        /**
         * Assess Knockouts
         */
        $knockouts->assessMinimumLend($calc->getNaf());
        $knockouts->assessLoanType($this->input['loan_product']);
        $knockouts->assessBankrupt($this->input['previous_bankrupt']);
        $knockouts->assessLowDocLoans($this->input, $calc->getNaf(), $calc->getRateChartSelection(), $calc->getDepositPercentage(), $this->input->isPropertyOwner());
        $knockouts->assessCreditHistory($this->input['credit_history']);
        $knockouts->assessCreditScore($this->input['credit_score_range']);
        $knockouts->assesAssetTypeAgeKnockout($calc->getActualTerm());
        $knockouts->assessTotalLoanAmount($calc->getNaf(), $calc->getMaxNafFullDoc());
        $knockouts->assessLtv($calc->getLtvOffRetail(), $calc->getMaxAllowableLtv());
        $knockouts->assessUsedAssetKnockout($this->input['sub_asset_type'], $this->input['vehicle_condition']);
        $knockouts->assessFullDoc($this->input['business_income_verification_method'], $this->input['credit_score_range'] ?: 0, $calc->getDepositPercentage());
        $knockouts->assessFullDocABN($this->input['business_income_verification_method'], $this->input['abn_registered_term'], $this->input['gst_registered_term'], $this->input['asset_type']);
        $knockouts->assessAssetAndPropertyOwner($this->input['asset_type'], $this->input->isPropertyOwner());

        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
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
        } else {
            $output['quotable'] = 'No';
        }

        // dd($knockouts->summary(),$output);

        return $output;
    }
}
