<?php

declare(strict_types=1);

namespace App\Quotes\Institutions;

use App\Quotes\Enums\CreditHistory;
use App\Quotes\Institutions\AzoraCommercial\Calculations;
use App\Quotes\Institutions\AzoraCommercial\Definitions;
use App\Quotes\Institutions\AzoraCommercial\KnockOuts;

class AzoraCommercial extends Institution implements Definitions
{
    public function getOutput()
    {
        $calc = new Calculations($this->input);
        $knockouts = new KnockOuts();

        $knockouts->assessMinimumLend($calc->getNaf());
        $knockouts->assessLoanType($this->input->loanProduct);
        $knockouts->assessBankrupt($this->input->previousBankrupt);
        $knockouts->assessAssetAge($calc->getActualTerm());
        $knockouts->assessCreditHistory(CreditHistory::tryFrom($this->input->creditHistory));
        $knockouts->assessCreditScore($this->input->creditScoreRange, $calc->getMinCreditScore());
        $knockouts->assessAbn($this->input->abnRegisteredTerm);
        $knockouts->assessMaxLoanAmount($calc->getNaf(), $calc->getMaxLoanAmount());
        $knockouts->assessLtv($calc->getLtvOffRetail(), static::MAX_ALLOWABLE_LTV);
        $knockouts->assessDeposit(
            $calc->getProductType(),
            $calc->getNaf(),
            $this->input->isPropertyOwner(),
            $calc->getDepositPercentage(),
        );
        $knockouts->assessAssetKnockouts($calc->getAssetType());
        $knockouts->assessGst(
            $calc->getProductType(),
            $this->input->isPropertyOwner(),
            $this->input->gstRegisteredTerm
        );
        $knockouts->assessAgeOfBorrower($this->input->applicantAge());
        $knockouts->assessAssetForAccelerate($calc->getProductType(), $calc->getAssetType());

        $output = [];
        $output['name'] = $this->lender->name;
        $output['logoClass'] = $this->lender->logo_class;
        $output['supportingDocs'] = ['Please check with lender.'];

        if (! $knockouts->proceed()) {
            $output['quotable'] = 'No';

            return $output;
        }

        $rates = $calc->getRates();
        $commissions = $calc->getCommissionIncGst();
        $repayments = $calc->getMonthlyPayment();

        $output['quotable'] = 'Yes';
        $output['actual_payment'] = [
            'Base Rate' => $rates['actual']['base_rate'],
            'Customer Rate' => $rates['actual']['customer_rate'],
            'Term in Months' => $calc->getActualTerm(),
            'Monthly Payment' => $repayments['actual'],
            'Commission Inc GST' => $commissions['actual'],
            'Bank Fees' => $calc->getChattelMortgageLenderFee(),
            'Broker Fee' => $calc->getActualBrokerFee(),
            'NAF' => $calc->getNaf(),
            'Balloon' => $calc->getActualResidualAmount(),
            'Account Fee' => $calc->getMonthlyAccountFee(),
            'Risk Fee' => static::RISK_FEE,
            'PPSR Fee' => static::PPSR_FEE,
        ];
        $output['base_rate_payment'] = [
            'Base Rate' => $rates['base']['base_rate'],
            'Customer Rate' => $rates['base']['customer_rate'],
            'Term in Months' => $calc->getActualTerm(),
            'Monthly Payment' => $repayments['base'],
            'Commission Inc GST' => $commissions['base'],
            'Bank Fees' => $calc->getChattelMortgageLenderFee(),
            'Broker Fee' => $calc->getActualBrokerFee(),
            'NAF' => $calc->getNaf(),
            'Balloon' => $calc->getActualResidualAmount(),
            'Account Fee' => $calc->getMonthlyAccountFee(),
        ];
        $output['max_rate_payment'] = [
            'Base Rate' => $rates['max']['base_rate'],
            'Customer Rate' => $rates['max']['customer_rate'],
            'Term in Months' => $calc->getActualTerm(),
            'Monthly Payment' => $repayments['max'],
            'Commission Inc GST' => $commissions['max'],
            'Bank Fees' => $calc->getChattelMortgageLenderFee(),
            'Broker Fee' => $calc->getActualBrokerFee(),
            'NAF' => $calc->getNaf(),
            'Balloon' => $calc->getActualResidualAmount(),
            'Account Fee' => $calc->getMonthlyAccountFee(),
        ];

        $output['variables'] = [
            'ppsr' => static::PPSR_FEE,
            'monthly_account_fee' => $calc->getMonthlyAccountFee(),
            'setup_risk_fee' => static::RISK_FEE,
        ];

        return $output;
    }
}
