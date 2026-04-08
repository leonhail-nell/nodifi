<?php

namespace App\Models\Application;

use App\Enums\ConsumerAsset\CustomerPriority;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Models\Model;
use App\Nodifi\Money\Money;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;

/**
 * @property \Illuminate\Support\Collection<array-key, \App\Enums\ConsumerAsset\CustomerPriority>|null $customer_priorities
 * @property-read string $bid_filename
 * @property-read \App\Models\Application\BidLender|null $primary_lender
 * @property-read \App\Models\Application\BidLender|null $alternative_lender
 * @property-read string $formatted_referral_fee
 * @property-read string|null $token
 */
class Bid extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'bid_id';

    public static $excludeFromSchemaAttributes = [
        'has_changing_circumstances',
        'changing_circumstances_details',
    ];

    /** @var list<string> */
    protected $fillable = [
        'guid',
        'recommendation_cost',
        'recommendation_priorities',
        'recommendation_needs_objectives',
        'recommendation_circumstances',
        'recommendation_other',
        'alternative_summary',
        'client_lender_preference',
        'why_this_lender',
        'client_budgeted_monthly_repayment',
        'client_additional_payments',
        'client_settlement',
        'customer_priorities_ratings',
        'customer_priorities',
        'other_priorities',
        'referral_fee_payment',
        'referral_partner_name',
        'referral_fee_estimate',
        'referral_fee_method',
        'client_found_asset',
        'asset_preference_type',
        'file_url',
        'tmd_client_fit',
        'tmd_client_recommendation_reason',
        'tmd_client_recommendation_reason_other',
        'has_changing_circumstances',
        'changing_circumstances_details',
        'document_id',
        'document_sent_at',
        'document_signed_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'guid' => 'string',
        'application_id' => 'string',
        'recommendation_cost' => 'string',
        'recommendation_priorities' => 'string',
        'recommendation_needs_objectives' => 'string',
        'recommendation_circumstances' => 'string',
        'recommendation_other' => 'string',
        'alternative_summary' => 'string',
        'client_lender_preference' => 'string',
        'why_this_lender' => 'string',
        'client_budgeted_monthly_repayment' => 'integer',
        'client_additional_payments' => 'string',
        'client_settlement' => 'string',
        'customer_priorities_ratings' => 'string',
        'other_priorities' => 'string',
        'referral_fee_payment' => 'boolean',
        'referral_partner_name' => 'string',
        'referral_fee_estimate' => 'decimal:2',
        'referral_fee_method' => ReferralHubFeeType::class,
        'client_found_asset' => 'integer',
        'asset_preference_type' => 'string',
        'file_url' => 'string',
        'tmd_client_fit' => 'string',
        'tmd_client_recommendation_reason' => 'string',
        'tmd_client_recommendation_reason_other' => 'string',
        'document_id' => 'string',
        'document_sent_at' => 'datetime',
        'document_signed_at' => 'datetime',
        'has_changing_circumstances' => 'boolean',
        'changing_circumstances_details' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Bid::FOREIGN_KEY_NAME;
    }

    public static function generatedPdfEvent()
    {
        return 'run.bid';
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'bidLenders' => 'bid-lenders',
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\BidLender, $this>
     */
    public function bidLenders(): HasMany
    {
        return $this->hasMany(BidLender::class);
    }

    /**
     * Return validations attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! isset($this->attributes['file_url']) || blank($this->attributes['file_url'])) {
            return null;
        }

        if (Storage::disk()->getAdapter() instanceof AwsS3V3Adapter) {
            return Storage::temporaryUrl($this->attributes['file_url'], now()->addMinutes(5), [
                'ResponseContentType' => 'application/pdf',
            ]);
        }

        return asset($this->attributes['file_url']);
    }

    public function borrowers(): Collection
    {
        return $this
            ->application
            ->people
            ->filter->isBorrower()
            ->values();
    }

    public function isSent(): bool
    {
        return filled($this->document_sent_at);
    }

    public function isSigned(): bool
    {
        return filled($this->document_signed_at);
    }

    public function isVoid(): bool
    {
        if (! $this->application) {
            return false;
        }

        $bids = $this->application->bids
            ->sortBy('created_at')
            ->values();

        if ($bids->count() <= 1) {
            return false;
        }

        $secondToLastBid = $bids->get($bids->count() - 2);

        return filled($secondToLastBid?->document_sent_at)
            || filled($secondToLastBid?->document_signed_at);
    }

    protected function bidFilename(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $borrowers = $this->borrowers()->first();

                return vsprintf('%s-%s %s-%s.pdf', [
                    config('tenants.bid.document_name'),
                    $borrowers->first_name,
                    $borrowers->last_name,
                    $this->updated_at->format('YmdHis'),
                ]);
            }
        );
    }

    protected function formattedReferralFee(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this->referral_fee_method === ReferralHubFeeType::FlatFee => Money::make($this->referral_fee_estimate)->toDollars(),
                $this->referral_fee_method === ReferralHubFeeType::Percentage => $this->referral_fee_estimate.'%',
                default => Money::make(0)->toDollars(),
            },
        );
    }

    protected function primaryLender(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->bidLenders()->primary()->latest()->first()
        );
    }

    protected function alternativeLender(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->bidLenders()->alternative()->latest()->first()
        );
    }

    protected function customerPriorities(): Attribute
    {
        return Attribute::make(
            get: fn () => is_null($this->customer_priorities_ratings)
                    ? null
                    : Str::of($this->customer_priorities_ratings)
                        ->trim('[]')
                        ->explode(',')
                        ->unique()
                        ->map(CustomerPriority::tryFrom(...))
                        ->filter()
                        ->values(),
            set: fn (?iterable $value) => [
                'customer_priorities_ratings' => is_null($value)
                    ? null
                    : sprintf('[%s]', collect($value)
                        ->filter()
                        ->map->value
                        ->unique()
                        ->join(',')
                    ),
            ]
        );
    }
}
