<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Loan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PopulateActualFromQuotedFields implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public Loan $loan,
    ) {}

    public function handle()
    {
        $this->loan->update([
            'actual_monthly_payments' => $this->loan->quoted_monthly_payments,
            'actual_payment_terms' => $this->loan->quoted_payment_terms,
            'actual_total_amount_financed' => $this->loan->quoted_naf,
            'actual_balloon' => $this->loan->quoted_balloon,
            'actual_base_rate' => $this->loan->quoted_base_rate,
            'actual_customer_rate' => $this->loan->quoted_customer_rate,
            'actual_broker_commission_inc_gst' => $this->loan->quoted_broker_commission_inc_gst,
            'actual_bank_fees' => $this->loan->quoted_bank_fees,
            'actual_account_fee' => $this->loan->quoted_account_fee,
            'actual_ppsr_fee' => $this->loan->quoted_ppsr_fee,
            'actual_term_months' => $this->loan->requested_term_months,
            'actual_broker_fee' => $this->loan->requested_broker_fee,
            'actual_writing_rate' => $this->loan->requested_writing_rate,
            'actual_payment_frequency' => $this->loan->requested_payment_frequency,
            'actual_required_loan_amount' => $this->loan->requested_required_loan_amount,
            'actual_lender_quote_algorithm_slug' => $this->loan->selected_lender_quote_algorithm_slug,
        ]);
    }
}
