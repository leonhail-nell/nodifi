<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Calculators\StructuredPayments\AmortisationReport;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Models\Application\Application as NodifiApplication;
use App\Nodifi\Services\AppCloneService;
use Flat3\Lodata\Attributes\LodataBoolean;
use Flat3\Lodata\Attributes\LodataDate;
use Flat3\Lodata\Attributes\LodataDateTimeOffset;
use Flat3\Lodata\Attributes\LodataDouble;
use Flat3\Lodata\Attributes\LodataGuid;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[
    LodataIdentifier('Applications'),
    LodataTypeIdentifier('Application'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataInt64(name: 'source_application_id', source: 'source_application_id'),
    LodataString(name: 'name', source: 'name'),
    LodataString(name: 'description', source: 'description'),
    LodataInt64(name: 'user_id', source: 'owner_user_id'),
    LodataInt64(name: 'group_id', source: 'group_id'),
    LodataGuid(name: 'guid', source: 'guid'),
    LodataDate(name: 'submitted_to_lender_date', source: 'submitted_to_lender_date'),
    LodataDate(name: 'approval_date', source: 'approval_date'),
    LodataDate(name: 'settlement_date', source: 'settlement_date'),
    LodataDate(name: 'closed_date', source: 'closed_date'),
    LodataString(name: 'status', source: 'status'),
    LodataString(name: 'stage', source: 'stage'),
    LodataString(name: 'notes', source: 'notes'),
    LodataString(name: 'finance_for_business_purposes', source: 'finance_for_business_purposes'),
    LodataString(name: 'loan_type', source: 'loan_type'),
    LodataString(name: 'box_folder_id', source: 'box_folder_id'),
    LodataString(name: 'application_type', source: 'type'),
    LodataString(name: 'lender', source: 'lender'),
    LodataInt64(name: 'term_months', source: 'actual_term_months'),
    LodataDouble(name: 'base_rate', source: 'actual_base_rate'),
    LodataDouble(name: 'customer_rate', source: 'actual_customer_rate'),
    LodataDouble(name: 'balloon', source: 'actual_balloon'),
    LodataDouble(name: 'total_amount_financed', source: 'actual_total_amount_financed'),
    LodataDouble(name: 'bank_fees', source: 'actual_bank_fees'),
    LodataDouble(name: 'broker_fee', source: 'actual_broker_fee'),
    LodataDouble(name: 'broker_commission_inc_gst', source: 'actual_broker_commission_inc_gst'),
    LodataDouble(name: 'account_fee', source: 'actual_account_fee'),
    LodataString(name: 'lender_reference', source: 'actual_lender_reference'),
    LodataDouble(name: 'partner_split', source: 'actual_partner_split'),
    LodataDouble(name: 'risk_fee', source: 'actual_risk_fee'),
    LodataDouble(name: 'ppsr_fee', source: 'actual_ppsr_fee'),
    LodataDouble(name: 'lender_rebate', source: 'actual_lender_rebate'),
    LodataDateTimeOffset(name: 'actual_early_payout_date', source: 'actual_early_payout_date'),
    LodataDouble(name: 'payout_quote', source: 'payout_quote'),
    LodataDateTimeOffset(name: 'payout_expiry', source: 'payout_expiry'),
    LodataDouble(name: 'actual_payout_amount', source: 'actual_payout_amount'),
    LodataDouble(name: 'actual_other_bank_fees', source: 'actual_other_bank_fees'),
    LodataBoolean(name: 'origination_fee_financed', source: 'origination_fee_financed'),
    LodataBoolean(name: 'risk_fee_financed', source: 'risk_fee_financed'),
    LodataBoolean(name: 'ppsr_fee_financed', source: 'ppsr_fee_financed'),
    LodataBoolean(name: 'other_bank_fees_financed', source: 'other_bank_fees_financed'),
    LodataBoolean(name: 'bank_fees_financed', source: 'bank_fees_financed'),
    LodataString(name: 'next_twelve_months_payments', source: 'next_twelve_months_payments'),
    LodataString(name: 'loan_repayment', source: 'loan_repayment'),
    LodataString(name: 'remaining_loan_balance', source: 'remaining_loan_balance'),
    LodataString(name: 'structured_loan_payments', source: 'structured_loan_payments'),
    LodataDateTimeOffset(name: 'created_at', source: 'created_at'),
    LodataDateTimeOffset(name: 'updated_at', source: 'updated_at'),
]
/**
 * @property-read string|null $finance_for_business_purposes
 * @property-read string|null $lender
 * @property-read string|null $loan_type
 */
class Application extends NodifiApplication
{
    public $writeable = [
        'status',
        'stage',
        'submitted_to_lender_date',
        'approval_date',
        'settlement_date',
        'closed_date',
        'user_id',
        'group_id',
        'owner_user_id',
        'source_application_id',
    ];

    protected $with = [
        'loan.actualLender',
        'calculation',
        'calculators',
        'people',
        'businesses',
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (! is_null($model->source_application_id && $model->clone == 0)) {
                AppCloneService::$routeName = 'clone';

                tap(new AppCloneService([
                    'data' => [
                        'source-application-id' => $model->source_application_id,
                        'destination-application-id' => $model->id,
                    ],
                ], false))->run();
            }
        });
    }

    public function getAttribute($key)
    {
        // For this specfic Lodata variation of application, these are some fields that we know we want to surface from the related 'Loan'
        if (in_array($key, [
            'actual_term_months',
            'actual_base_rate',
            'actual_customer_rate',
            'actual_balloon',
            'actual_total_amount_financed',
            'actual_bank_fees',
            'actual_broker_fee',
            'actual_account_fee',
            'actual_broker_commission_inc_gst',
            'actual_lender_reference',
            'actual_risk_fee',
            'actual_ppsr_fee',
            'actual_lender_rebate',
            'payout_quote',
            'payout_expiry',
            'actual_payout_amount',
            'actual_other_bank_fees',
            'origination_fee_financed',
            'risk_fee_financed',
            'ppsr_fee_financed',
            'bank_fees_financed',
            'other_bank_fees_financed',
        ])) {
            return $this->loan?->getAttribute($key);
        }

        return parent::getAttribute($key);
    }

    #[LodataRelationship(name: 'User')]
    public function owner(): BelongsTo
    {
        return parent::owner();
    }

    #[LodataRelationship(name: 'Group')]
    public function group(): BelongsTo
    {
        return parent::group();
    }

    #[LodataRelationship(name: 'FinancialLogs')]
    public function financialLogs(): HasMany
    {
        return parent::financialLogs();
    }

    #[LodataRelationship(name: 'Parts')]
    public function parts(): HasMany
    {
        return parent::parts();
    }

    public function amortisationReport(): ?AmortisationReport
    {
        return once(function (): ?AmortisationReport {
            $hasValidReport = $this->loan?->actual_term_payments > 0
                && $this->loan->product_type?->supportsStructuredPayments();

            if ($hasValidReport) {
                return new AmortisationReport($this);
            }

            return null;
        });
    }

    protected function loanType(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->loan?->loan_type,
        );
    }

    protected function boxFolderId(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->box?->folder,
        );
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->loan?->actualLender?->name
        );
    }

    protected function financeForBusinessPurposes(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->loan?->finance_for_business_purposes
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->purchases->pluck('description')->filter(
                fn ($description) => filled($description)
            )->implode(', ') ?: '',
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function loanRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->amortisationReport()?->payment->toFloat() ?: '0.00',
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function nextTwelveMonthsPayments(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->amortisationReport()?->nextTwelveMonthsPayments->toFloat() ?: '0.00',
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function remainingLoanBalance(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->amortisationReport()?->remainingBalance->toFloat() ?: '0.00',
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function structuredLoanPayments(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->amortisationReport()?->scheduledPayments->map(
                fn (AdditionalPayment $payment) => vsprintf('Payment %d (%s) - %s', [
                    $payment->period,
                    $payment->date->format('d/m/Y'),
                    $payment->amount->toDollars(),
                ])
            )->implode(PHP_EOL) ?: '',
        );
    }
}
