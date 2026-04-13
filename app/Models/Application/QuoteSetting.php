<?php

namespace App\Models\Application;

use App\Enablement\Quotes\Contracts\DetailsQuote;
use App\Enums\FinancialMethod;
use App\Enums\ProductType;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\QuoteType;
use App\Models\Model;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use App\User;
use Brick\Math\BigDecimal;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * @property-read FixedPayment $balloon
 */
class QuoteSetting extends Model implements DetailsQuote
{
    use HasFactory;
    use HasSnowflakes;

    // default `type`
    const TYPE = 'quote-settings';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'quote_setting_id';

    public static $excludeFromSchemaAttributes = [
        'product_type',
        'quote_type',
        'balloon_method',
        'balloon_percentage',
    ];

    /** @var list<string> */
    protected $fillable = [
        'active',
        'name',
        'loan_product',
        'product_type',
        'quote_type',
        'amount_required',
        'term_requested',
        'balloon_requested',
        'balloon_method',
        'balloon_percentage',
        'asset_type',
        'sub_asset_type',
        'vendor_type',
        'vehicle_condition',
        'vehicle_year',
        'nvic',
        'trade_low',
        'trade_value',
        'retail_value',
        'applicant_type',
        'residential_status',
        'property_owner',
        'employment_type',
        'credit_history',
        'requested_broker_fee',
        'requested_writing_rate',
        'term_current_employment',
        'previous_bankrupt',
        'vehicle_purchase_price',
        'deposit',
        'term_current_residential',
        'payout_amount',
        'business_in_operation_term',
        'abn_registered_term',
        'gst_registered_term',
        'term_previous_residential',
        'term_previous_employment',
        'gap_between_jobs',
        'vehicle_make',
        'vehicle_model',
        'vehicle_variant',
        'vehicle_series',
        'vehicle_transmission',
        'vehicle_fuel_type',
        'vehicle_body_type',
        'vehicle_glasses_description',
        'vehicle_doors',
        'vehicle_gross_mass',
        'vehicle_rrp',
        'business_income_verification_method',
        'status',
        'date_of_birth',
        'description',
        'credit_score_range',
        'payment_terms',
        'customer_discount_rate',
        'template',
        'asset_broker',
        'dealer_retail',
        'brokerage_amount',
        'brokerage_method',
        'electric_vehicle',
    ];

    /**
     *  Setup model event hooks for guid.
     */
    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->guid = (string) Str::uuid();
        });
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public static function allAccessible($user): Collection
    {
        $records = collect([]);

        if (is_null($user)) {
            return $records;
        }

        $users = User::allAccessible($user)->pluck('id')->toArray();

        $records = $records->merge(self::whereHas('owner', function ($query) use ($users) {
            $query->whereIn('id', $users);
        })->get());

        return $records;
    }

    public function quoteName(): string
    {
        return $this->name ?: '';
    }

    public function productType(): string
    {
        return $this->product_type->value ?? '';
    }

    public function balloonAmount(): ?float
    {
        return ($amount = $this->balloon_requested) ? (float) $amount : null;
    }

    public function loanAmount(): ?float
    {
        return ($amount = $this->amount_required) ? (float) $amount : null;
    }

    public function loanTerm(): ?int
    {
        return $this->term_requested ? (int) $this->term_requested : null;
    }

    public function loanFrequency(): ?Frequency
    {
        return Frequency::monthly();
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
            'owner' => null,
            'quote' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return MorphOne<Quote, $this>
     */
    public function quote(): MorphOne
    {
        return $this->morphOne(Quote::class, 'quoteable');
    }

    public function scopeAccessible(Builder $query, User $user)
    {
        $query->whereHas('owner', function (Builder $query) use ($user) {
            /** @var Builder<User> $query */
            $query->active()->accessible($user);
        });
    }

    public function scopeApplication(Builder $query): void
    {
        $query->where('quote_type', QuoteType::Application);
    }

    public function scopeSecured(Builder $query): void
    {
        $query->where('product_type', ProductType::Secured);
    }

    public function scopeStandalone(Builder $query): void
    {
        $query->where('quote_type', QuoteType::Standalone);
    }

    public function scopeUnsecured(Builder $query): void
    {
        $query->where('product_type', ProductType::Unsecured);
    }

    public function resolveBrokerageAmount(): float
    {
        return (float) match (true) {
            $this->brokerage_method === BrokerageMethod::Percentage->value => $this->calculateBrokeragePercentage(),
            default => $this->brokerage_amount,
        };
    }

    /**
     * @return Attribute<FixedPayment, never>
     */
    public function balloon(): Attribute
    {
        return Attribute::get(fn () => FixedPayment::forMethod(
            method: $this->balloon_method,
            amount: Money::make($this->balloon_requested),
            ofAmount: Money::make($this->amount_required),
            percentage: BigDecimal::of($this->balloon_percentage ?: 0)
        ));
    }

    /**
     * We are return an empty string as a lender comparison is not specific to a single lender.
     */
    public function lenderName(): string
    {
        return '';
    }

    public function isApplicationQuote(): bool
    {
        return $this->quote_type === QuoteType::Application;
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
            'guid' => 'string',
            'active' => 'integer',
            'name' => 'string',
            'loan_product' => 'string',
            'product_type' => ProductType::class,
            'quote_type' => QuoteType::class,
            'amount_required' => 'double',
            'term_requested' => 'string',
            'balloon_requested' => 'double',
            'balloon_method' => FinancialMethod::class,
            'balloon_percentage' => 'double',
            'asset_type' => 'string',
            'sub_asset_type' => 'string',
            'vendor_type' => 'string',
            'vehicle_condition' => 'string',
            'vehicle_year' => 'string',
            'nvic' => 'string',
            'trade_low' => 'double',
            'trade_value' => 'double',
            'retail_value' => 'double',
            'applicant_type' => 'string',
            'residential_status' => 'string',
            'property_owner' => 'string',
            'employment_type' => 'string',
            'credit_history' => 'string',
            'requested_broker_fee' => 'string',
            'requested_writing_rate' => 'string',
            'term_current_employment' => 'string',
            'previous_bankrupt' => 'string',
            'vehicle_purchase_price' => 'double',
            'deposit' => 'double',
            'term_current_residential' => 'string',
            'payout_amount' => 'double',
            'business_in_operation_term' => 'string',
            'abn_registered_term' => 'string',
            'gst_registered_term' => 'string',
            'term_previous_residential' => 'string',
            'term_previous_employment' => 'string',
            'gap_between_jobs' => 'string',
            'vehicle_make' => 'string',
            'vehicle_model' => 'string',
            'vehicle_variant' => 'string',
            'vehicle_series' => 'string',
            'vehicle_transmission' => 'string',
            'vehicle_fuel_type' => 'string',
            'vehicle_body_type' => 'string',
            'vehicle_glasses_description' => 'string',
            'vehicle_doors' => 'string',
            'vehicle_gross_mass' => 'string',
            'vehicle_rrp' => 'string',
            'business_income_verification_method' => 'string',
            'status' => 'string',
            'date_of_birth' => 'date',
            'description' => 'string',
            'credit_score_range' => 'string',
            'payment_terms' => 'string',
            'customer_discount_rate' => 'string',
            'template' => 'integer',
            'asset_broker' => 'string',
            'dealer_retail' => 'double',
            'brokerage_amount' => 'double',
            'brokerage_method' => 'string',
            'electric_vehicle' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected function calculateBrokeragePercentage(): float
    {
        return FixedPayment::percentage(
            percentage: BigDecimal::of($this->brokerage_amount ?: 0),
            ofAmount: Money::make($this->amount_required),
        )->amount->toFloat();
    }
}
