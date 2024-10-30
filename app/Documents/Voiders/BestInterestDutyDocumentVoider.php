<?php

declare(strict_types=1);

namespace App\Documents\Voiders;

use App\Documents\Concerns\ShouldVoidIfHasReasons;
use App\Documents\Contracts\CanVoidDocument;
use App\Documents\Exceptions\DocumentVoiderException;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use Illuminate\Support\Collection;
use RuntimeException;

final readonly class BestInterestDutyDocumentVoider implements CanVoidDocument
{
    use ShouldVoidIfHasReasons;

    private function __construct(private Application $application) {}

    public static function forApplication(Application $application): self
    {
        return new self($application);
    }

    public function reasons(): Collection
    {
        // If the application does not have a BID this is a special case where we always return an empty Collection
        if (is_null($this->application->bid) || ! $this->application->bid->isSent()
        ) {
            return collect();
        }

        return collect()
            ->merge($this->voidReasonsForLoanComparison())
            ->mergeWhen($this->application->bid->isSent(), [VoidReason::message('The existing bid has been sent and so need to create a new one.')]);
    }

    public function void(): void
    {
        throw_if(
            $this->shouldVoid() === false,
            DocumentVoiderException::noReasonToVoid($this->document())
        );

        $existingBid = $this->application->bid;
        $existingAlternateBidLender = $this->application->bid?->alternative_lender;

        throw_if(
            is_null($existingBid) || is_null($existingAlternateBidLender),
            DocumentVoiderException::documentRecordDoesNotExist($this->document())
        );

        $newBid = $this->application->bid()->create([
            'recommendation_cost' => $existingBid->recommendation_cost,
            'recommendation_priorities' => $existingBid->recommendation_priorities,
            'recommendation_needs_objectives' => $existingBid->recommendation_needs_objectives,
            'recommendation_circumstances' => $existingBid->recommendation_circumstances,
            'recommendation_other' => $existingBid->recommendation_other,
            'alternative_summary' => $existingBid->alternative_summary,
            'client_lender_preference' => $existingBid->client_lender_preference,
            'why_this_lender' => $existingBid->why_this_lender,
            'client_budgeted_monthly_repayment' => $existingBid->client_budgeted_monthly_repayment,
            'client_additional_payments' => $existingBid->client_additional_payments,
            'client_settlement' => $existingBid->client_settlement,
            'customer_priorities_ratings' => $existingBid->customer_priorities_ratings,
            'other_priorities' => $existingBid->other_priorities,
            'referral_partner_name' => $existingBid->referral_partner_name,
            'referral_fee_estimate' => $existingBid->referral_fee_estimate,
            'client_found_asset' => $existingBid->client_found_asset,
            'asset_preference_type' => $existingBid->asset_preference_type,
            'tmd_client_fit' => $existingBid->tmd_client_fit,
            'tmd_client_recommendation_reason' => $existingBid->tmd_client_recommendation_reason,
            'tmd_client_recommendation_reason_other' => $existingBid->tmd_client_recommendation_reason_other,
        ]);

        $newBid->bidLenders()->create([
            'lender_type' => $existingAlternateBidLender->lender_type,
            'lender_name' => $existingAlternateBidLender->lender_name,
            'lender_logo_class' => $existingAlternateBidLender->lender_logo_class,
            'loan_term' => $existingAlternateBidLender->loan_term,
            'balloon_amount' => $existingAlternateBidLender->balloon_amount,
            'rate_range_from' => $existingAlternateBidLender->rate_range_from,
            'rate_range_to' => $existingAlternateBidLender->rate_range_to,
            'payment_range_from' => $existingAlternateBidLender->payment_range_from,
            'payment_range_to' => $existingAlternateBidLender->payment_range_to,
            'required_loan_amount' => $existingAlternateBidLender->required_loan_amount,
            'loan_fees_amount' => $existingAlternateBidLender->loan_fees_amount,
            'total_loan_amount' => $existingAlternateBidLender->total_loan_amount,
            'total_cost_range_from' => $existingAlternateBidLender->total_cost_range_from,
            'total_cost_range_to' => $existingAlternateBidLender->total_cost_range_to,
            'brokerage_commission_from' => $existingAlternateBidLender->brokerage_commission_from,
            'brokerage_commission_to' => $existingAlternateBidLender->brokerage_commission_to,
            'origination_fee' => $existingAlternateBidLender->origination_fee,
            'establishment_fee' => $existingAlternateBidLender->establishment_fee,
            'risk_fee' => $existingAlternateBidLender->risk_fee,
            'ppsr_fee' => $existingAlternateBidLender->ppsr_fee,
            'monthly_account_fee' => $existingAlternateBidLender->monthly_account_fee,
            'payment_terms' => $existingAlternateBidLender->payment_terms,
            'base_rate' => $existingAlternateBidLender->base_rate,
            'customer_rate' => $existingAlternateBidLender->customer_rate,
            'brokerage_commission' => $existingAlternateBidLender->brokerage_commission,
            'total_commission' => $existingAlternateBidLender->total_commission,
            'monthly_payment' => $existingAlternateBidLender->monthly_payment,
        ]);

        $this->application->refresh();
    }

    public function document(): string
    {
        return 'BID';
    }

    private function voidReasonsForLoanComparison(): Collection
    {
        $loan = $this->application->loan;
        $actualLender = $this->application->loan?->actualLender;
        $primaryBidLender = $this->application->bid?->primary_lender;

        throw_if(
            is_null($loan) || is_null($actualLender) || is_null($primaryBidLender),
            new RuntimeException('Required data is missing from the application.')
        );

        $reasons = collect();

        if ($actualLender->name !== $primaryBidLender->lender_name) {
            $reasons->add(VoidReason::loanComparison('Lender Name', $actualLender->name, $primaryBidLender->lender_name));
        }

        if ($loan->actual_term_months !== (int) $primaryBidLender->loan_term) {
            $reasons->add(VoidReason::loanComparison('Term (months)', $loan->actual_term_months, (int) $primaryBidLender->loan_term));
        }

        if ($loan->actual_balloon !== $primaryBidLender->balloon_amount) {
            $reasons->add(VoidReason::loanComparison('Balloon', $loan->actual_balloon, $primaryBidLender->balloon_amount));
        }

        if ($loan->actual_required_loan_amount !== (float) $primaryBidLender->required_loan_amount) {
            $reasons->add(VoidReason::loanComparison('Required Loan Amount', $loan->actual_required_loan_amount, (float) $primaryBidLender->required_loan_amount));
        }

        if ($loan->actual_total_amount_financed !== (float) $primaryBidLender->total_loan_amount) {
            $reasons->add(VoidReason::loanComparison('Total Amount Financed', $loan->actual_total_amount_financed, (float) $primaryBidLender->total_loan_amount));
        }

        if ($loan->actual_broker_fee !== (float) $primaryBidLender->origination_fee) {
            $reasons->add(VoidReason::loanComparison('Broker Fee', $loan->actual_broker_fee, (float) $primaryBidLender->origination_fee));
        }

        if ($loan->actual_bank_fees !== (float) $primaryBidLender->establishment_fee) {
            $reasons->add(VoidReason::loanComparison('Bank Fees', $loan->actual_bank_fees, (float) $primaryBidLender->establishment_fee));
        }

        if ($loan->actual_risk_fee !== (float) $primaryBidLender->risk_fee) {
            $reasons->add(VoidReason::loanComparison('Risk Fee', $loan->actual_risk_fee, (float) $primaryBidLender->risk_fee));
        }

        if ($loan->actual_ppsr_fee !== (float) $primaryBidLender->ppsr_fee) {
            $reasons->add(VoidReason::loanComparison('PPSR Fee', $loan->actual_ppsr_fee, (float) $primaryBidLender->ppsr_fee));
        }

        if ($loan->actual_account_fee !== (float) $primaryBidLender->monthly_account_fee) {
            $reasons->add(VoidReason::loanComparison('Account Fee', $loan->actual_account_fee, (float) $primaryBidLender->monthly_account_fee));
        }

        if ($loan->actual_payment_terms !== $primaryBidLender->payment_terms) {
            $reasons->add(VoidReason::loanComparison('Payment Terms', $loan->actual_payment_terms, $primaryBidLender->payment_terms));
        }

        if ($loan->actual_base_rate !== (float) $primaryBidLender->base_rate) {
            $reasons->add(VoidReason::loanComparison('Base Rate', $loan->actual_base_rate, (float) $primaryBidLender->base_rate));
        }

        if ($loan->actual_customer_rate !== (float) $primaryBidLender->customer_rate) {
            $reasons->add(VoidReason::loanComparison('Customer Rate', $loan->actual_customer_rate, (float) $primaryBidLender->customer_rate));
        }

        if ($loan->actual_broker_commission_inc_gst !== (float) $primaryBidLender->brokerage_commission) {
            $reasons->add(VoidReason::loanComparison('Broker Commission (inc. GST)', $loan->actual_broker_commission_inc_gst, (float) $primaryBidLender->brokerage_commission));
        }

        if ($loan->total_commissions->toFloat() != (float) $primaryBidLender->total_commission) {
            $reasons->add(VoidReason::loanComparison('Total Commissions', $loan->total_commissions->toFloat(), (float) $primaryBidLender->total_commission));
        }

        if ($loan->actual_monthly_payments !== (float) $primaryBidLender->monthly_payment) {
            $reasons->add(VoidReason::loanComparison('Monthly Payments', $loan->actual_monthly_payments, (float) $primaryBidLender->monthly_payment));
        }

        return $reasons;
    }
}
