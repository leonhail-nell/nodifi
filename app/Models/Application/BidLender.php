<?php

namespace App\Models\Application;

use App\Enums\BidLenderType;
use App\Models\Model;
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

    protected $fillable = [
        'lender_type',
        'lender_name',
        'lender_logo_class',
        'loan_term',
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
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'bid_id' => 'string',
        'lender_type' => 'string',
        'lender_name' => 'string',
        'lender_logo_class' => 'string',
        'loan_term' => 'string',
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
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
            //'application' => null,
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

    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class);
    }

    /**
     * Return validations attached.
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

    protected function scopePrimary(Builder $query): Builder
    {
        return $query->where('lender_type', BidLenderType::Primary->value);
    }

    protected function scopeAlternative(Builder $query): Builder
    {
        return $query->where('lender_type', BidLenderType::Alternative->value);
    }
}
