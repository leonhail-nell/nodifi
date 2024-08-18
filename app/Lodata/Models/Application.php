<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Models\Application\Application as NodifiApplication;
use App\Nodifi\Services\AppCloneService;
use Flat3\Lodata\Attributes\LodataBoolean;
use Flat3\Lodata\Attributes\LodataDate;
use Flat3\Lodata\Attributes\LodataDateTimeOffset;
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
    LodataString(name: 'name', source: 'name', computed: true),
    LodataInt64(name: 'user_id', source: 'owner_user_id'),
    LodataInt64(name: 'group_id', computed: true, source: 'group_id'),
    LodataGuid(name: 'guid', source: 'guid'),
    LodataDate(name: 'submitted_to_lender_date', source: 'submitted_to_lender_date'),
    LodataDate(name: 'approval_date', source: 'approval_date'),
    LodataDate(name: 'settlement_date', source: 'settlement_date'),
    LodataDate(name: 'closed_date', source: 'closed_date'),
    LodataString(name: 'status', source: 'status'),
    LodataString(name: 'stage', source: 'stage'),
    LodataString(name: 'notes', source: 'notes'),
    LodataString(name: 'finance_for_business_purposes', source: 'finance_for_business_purposes', computed: true),
    LodataString(name: 'loan_type', source: 'loan_type', computed: true),
    LodataString(name: 'application_type', source: 'type', computed: true),
    LodataString(name: 'lender', source: 'lender', computed: true),
    LodataInt64(name: 'term_months', source: 'actual_term_months', computed: true),
    LodataInt64(name: 'base_rate', source: 'actual_base_rate', computed: true),
    LodataInt64(name: 'customer_rate', source: 'actual_customer_rate', computed: true),
    LodataInt64(name: 'balloon', source: 'actual_balloon', computed: true),
    LodataInt64(name: 'total_amount_financed', source: 'actual_total_amount_financed', computed: true),
    LodataInt64(name: 'bank_fees', source: 'actual_bank_fees', computed: true),
    LodataInt64(name: 'broker_fee', source: 'actual_broker_fee', computed: true),
    LodataInt64(name: 'broker_commission_inc_gst', source: 'actual_broker_commission_inc_gst', computed: true),
    LodataInt64(name: 'account_fee', source: 'actual_account_fee', computed: true),
    LodataInt64(name: 'lender_reference', source: 'actual_lender_reference', computed: true),
    LodataInt64(name: 'partner_split', source: 'actual_term_months', computed: true),
    LodataInt64(name: 'risk_fee', source: 'actual_risk_fee', computed: true),
    LodataInt64(name: 'ppsr_fee', source: 'actual_ppsr_fee', computed: true),
    LodataDateTimeOffset(name: 'actual_early_payout_date', source: 'actual_early_payout_date', computed: true),
    LodataInt64(name: 'payout_quote', source: 'payout_quote'),
    LodataDateTimeOffset(name: 'payout_expiry', source: 'payout_expiry'),
    LodataInt64(name: 'actual_payout_amount', source: 'actual_payout_amount'),
    LodataInt64(name: 'actual_other_bank_fees', source: 'actual_other_bank_fees'),
    LodataBoolean(name: 'origination_fee_financed', source: 'origination_fee_financed'),
    LodataBoolean(name: 'risk_fee_financed', source: 'risk_fee_financed'),
    LodataBoolean(name: 'ppsr_fee_financed', source: 'ppsr_fee_financed'),
    LodataBoolean(name: 'other_bank_fees_financed', source: 'other_bank_fees_financed'),
    LodataBoolean(name: 'bank_fees_financed', source: 'bank_fees_financed'),
    LodataDateTimeOffset(name: 'created_at', source: 'created_at'),
    LodataDateTimeOffset(name: 'updated_at', source: 'updated_at'),
]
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

    public function financeForBusinessPurposes(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->loan?->finance_for_business_purposes
        );
    }

    public function lender(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->loan?->actualLender?->name
        );
    }

    public function loanType(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->loan?->loan_type,
        );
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
            'actual_broker_commission_inc_gst',
            'actual_lender_reference',
            'actual_partner_split',
            'actual_risk_fee',
            'actual_ppsr_fee',
            'payout_quote',
            'payout_expiry',
            'actual_payout_amount',
            'actual_other_bank_fees',
            'origination_fee_financed',
            'risk_fee_financed',
            'ppsr_fee_financed',
            'other_bank_fees_financed',
        ])
        ) {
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
}
