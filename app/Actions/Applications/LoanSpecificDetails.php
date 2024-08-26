<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Http\Requests\Pages\Applications\LoanSpecificDetailsRequest;
use App\Models\Application\Application;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Nodifi\Concerns\Makeable;

class LoanSpecificDetails
{
    use Makeable;

    public function __invoke(Application $application, LoanSpecificDetailsRequest $request)
    {
        $application->update([
            'notes' => $request->input('notes'),
            'actual_early_payout_date' => $request->input('actual_early_payout_date'),
        ]);

        $lenderQuoteAlgorithm = LenderQuoteAlgorithm::where('lender_id', $request->integer('actual_lender_id'))->first();

        $application->loan->forceFill(collect($request->only([
            'actual_lender_id',
            'actual_lender_reference',
            'actual_term_months',
            'actual_balloon',
            'actual_customer_rate',
            'actual_broker_commission_inc_gst',
            'actual_base_rate',
            'actual_lender_fees',
            'actual_payment_frequency',
            'actual_payment_terms',
            'actual_monthly_payments',
            'actual_account_fee',
            'actual_bank_fees',
            'actual_broker_fee',
            'actual_risk_fee',
            'actual_ppsr_fee',
            'sale_type',
            'personal_loan_reason',
            'actual_required_loan_amount',
            'payout_quote',
            'payout_expiry',
            'actual_payout_amount',
            'actual_other_bank_fees',
            'origination_fee_financed',
            'risk_fee_financed',
            'ppsr_fee_financed',
            'other_bank_fees_financed',
            'bank_fees_financed',
            'actual_lender_rebate',
        ]))->reject(fn ($data) => is_null($data))->toArray())->save();

        $application->loan->update([
            'actual_lender_quote_algorithm_slug' => $lenderQuoteAlgorithm?->slug,
            'selected_lender_quote_algorithm_slug' => $lenderQuoteAlgorithm?->slug,
        ]);
    }
}
