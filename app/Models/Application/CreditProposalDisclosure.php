<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\ConsumerAsset\CustomerPriority;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Models\Model;
use App\Nodifi\Money\Money;
use App\Observers\Application\CreditProposalDisclosureObserver;
use Carbon\CarbonImmutable;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * @property Collection<array-key, CustomerPriority>|null $customer_priorities
 * @property string $formatted_referral_fee
 * @property-read  string $referral_partner_name
 * @property CarbonImmutable $created_at
 */
#[ObservedBy(CreditProposalDisclosureObserver::class)]
class CreditProposalDisclosure extends Model
{
    use HasFactory;
    use HasSnowflakes;

    public const VOIDABLE_FIELDS = [
        'lender_id',
        'tmd_client_fit',
        'tmd_client_recommendation_reason',
        'referral_payment',
        'referral_partner_name',
        'referral_fee_estimate',
    ];

    protected $guarded = [];

    /** @var list<string> */
    protected $fillable = [
        'client_settlement',
        'client_additional_payments',
        'why_this_lender',
        'client_lender_preference',
        'customer_priorities',
        'other_priorities',
        'lender_name',
        'client_budgeted_monthly_repayment',
        'needs_objectives',
        'priorities',
        'tmd_client_fit',
        'tmd_client_recommendation_reason',
        'tmd_client_recommendation_reason_other',
        'status',
        'lender_id',
        'fingerprint',
        'referral_payment',
        'referral_partner_name',
        'referral_fee_estimate',
        'referral_fee_method',
        'has_changing_circumstances',
        'changing_circumstances_details',
    ];

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return BelongsTo<Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    public function isCurrent(): bool
    {
        return $this->status === CreditProposalDisclosureStatus::Current;
    }

    public function isVoid(): bool
    {
        return $this->status === CreditProposalDisclosureStatus::Void;
    }

    public function void(): void
    {
        $this->update(['status' => CreditProposalDisclosureStatus::Void]);
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    public function willBeVoid(Lender $lender, Loan $loan, array $changes = []): bool
    {
        if (is_null($this->document_id)) {
            return false;
        }

        if (! is_null($this->sent_at)) {
            return true;
        }

        if ($lender->id !== $this->lender_id) {
            return true;
        }

        if (($amount = $changes['actual_total_amount_financed'] ?? null) && $amount > $loan->amountFinanced) {
            return true;
        }

        if ($loan->fingerprint() !== $this->fingerprint) {
            return true;
        }

        if (filled($changes) && (clone $this)->fill($changes)->isDirty(static::VOIDABLE_FIELDS)) {
            return true;
        }

        return false;
    }

    public function scopeCurrent(Builder $query): void
    {
        $query->where('status', CreditProposalDisclosureStatus::Current->name);
    }

    public function scopeVoid(Builder $query): void
    {
        $query->where('status', CreditProposalDisclosureStatus::Void->name);
    }

    public function formatPriorities(): ?string
    {
        return Str::replace(',', ', ', trim($this->priorities ?: '', '[]'));
    }

    public function isSent(): bool
    {
        return filled($this->sent_at);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'application_id' => 'string',
            'lender_id' => 'integer',
            'status' => CreditProposalDisclosureStatus::class,
            'tmd_client_fit' => 'boolean',
            'referral_payment' => 'boolean',
            'referral_fee_estimate' => 'decimal:2',
            'referral_fee_method' => ReferralHubFeeType::class,
            'client_budgeted_monthly_repayment' => 'string',
            'client_lender_preference' => 'string',
            'why_this_lender' => 'string',
            'priorities' => 'string',
            'other_priorities' => 'string',
            'client_additional_payments' => 'string',
            'client_settlement' => 'string',
            'needs_objectives' => 'string',
            'sent_at' => 'datetime',
            'lender_name' => 'string',
            'has_changing_circumstances' => 'bool',
            'changing_circumstances_details' => 'string',
        ];
    }

    protected function referralPartnerName(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Str::title($value),
        );
    }

    protected function formattedReferralFee(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this->referral_fee_method === ReferralHubFeeType::FlatFee => Money::make($this->referral_fee_estimate)->toDollars(),
                $this->referral_fee_method === ReferralHubFeeType::Percentage => $this->referral_fee_estimate.'%',
                filled($this->referral_partner_name) => Money::make($this->referral_fee_estimate)->toDollars(),
                default => Money::make(0)->toDollars(),
            },
        );
    }

    protected function customerPriorities(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::of($this->priorities ?: '')
                ->trim('[]')
                ->explode(',')
                ->unique()
                ->map(CustomerPriority::tryFrom(...))
                ->filter()
                ->values(),
            set: fn (?iterable $value) => [
                'priorities' => is_null($value)
                    ? null
                    : sprintf(
                        '[%s]',
                        collect($value)
                            ->filter()
                            ->map->value
                            ->unique()
                            ->join(',')
                    ),
            ]
        );
    }
}
