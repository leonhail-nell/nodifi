<?php

namespace App\Models\Application;

use App\Casts\Money;
use App\Enums\BidLenderType;
use App\Models\Model;
use App\Nodifi\Enum\Values\Frequency;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BidLender extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'bid_lender_id';

    public static $excludeFromSchemaAttributes = [
        'payment_frequency',
        'loan_term_months',
        'regular_repayment',
    ];

    /** @var list<string> */
    protected $fillable = [
        'lender_type',
        'lender_name',
        'lender_logo_class',
        'loan_term',
        'payment_frequency',
        'loan_term_months',
        'balloon_amount',
        'rate_range_from',
        'rate_range_to',
        'payment_range_from',
        'payment_range_to',
        'required_loan_amount',
        'loan_fees_amount',
        'total_loan_amount',
        'total_cost_range_from',
        'total_cost_range_to',
        'brokerage_commission_from',
        'brokerage_commission_to',
        'origination_fee',
        'establishment_fee',
        'risk_fee',
        'ppsr_fee',
        'monthly_account_fee',
        'payment_terms',
        'base_rate',
        'customer_rate',
        'brokerage_commission',
        'total_commission',
        'monthly_payment',
        'regular_repayment',
    ];

    public static function foreignKeyName()
    {
        return BidLender::FOREIGN_KEY_NAME;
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
            // 'application' => null,
            'bid' => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->bid->application();
    }

    /**
     * @return BelongsTo<Bid, $this>
     */
    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class);
    }

    /**
     * Return validations attached.
     *
     * @return MorphMany<Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public function isPrimary(): bool
    {
        return $this->lender_type === BidLenderType::Primary->value;
    }

    public function isAlternative(): bool
    {
        return $this->lender_type === BidLenderType::Alternative->value;
    }

    public function formattedLoanTerm(): string
    {
        $frequency = Frequency::from($this->payment_frequency ?: Frequency::monthly()->value);

        $value = vsprintf('%s %s', [
            $this->loan_term ?: '-',
            $frequency->suffix(),
        ]);

        if (! in_array($frequency->value, [Frequency::monthly()->value, Frequency::structured()->value], true)) {
            $paymentTermInMonths = $this->loan_term_months;

            return sprintf('%s (%s Months)', $value, $paymentTermInMonths);
        }

        return $value;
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
            'bid_id' => 'string',
            'lender_type' => 'string',
            'lender_name' => 'string',
            'lender_logo_class' => 'string',
            'loan_term' => 'string',
            'payment_frequency' => 'string',
            'loan_term_months' => 'integer',
            'balloon_amount' => 'decimal:2',
            'rate_range_from' => 'decimal:2',
            'rate_range_to' => 'decimal:2',
            'payment_range_from' => 'decimal:2',
            'payment_range_to' => 'decimal:2',
            'required_loan_amount' => 'decimal:2',
            'loan_fees_amount' => 'decimal:2',
            'total_loan_amount' => 'decimal:2',
            'total_cost_range_from' => 'decimal:2',
            'total_cost_range_to' => 'decimal:2',
            'brokerage_commission_from' => 'decimal:2',
            'brokerage_commission_to' => 'decimal:2',
            'origination_fee' => 'decimal:2',
            'establishment_fee' => 'decimal:2',
            'risk_fee' => 'decimal:2',
            'ppsr_fee' => 'decimal:2',
            'monthly_account_fee' => 'decimal:2',
            'payment_terms' => 'string',
            'base_rate' => 'decimal:2',
            'customer_rate' => 'decimal:2',
            'brokerage_commission' => 'decimal:2',
            'total_commission' => 'decimal:2',
            'monthly_payment' => 'decimal:2',
            'regular_repayment' => Money::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected function scopePrimary(Builder $query): Builder
    {
        return $query->where('lender_type', BidLenderType::Primary->value);
    }

    protected function scopeAlternative(Builder $query): Builder
    {
        return $query->where('lender_type', BidLenderType::Alternative->value);
    }
}
