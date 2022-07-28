<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class BidLender extends Model
{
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
        'id'                        => 'integer',
        'bid_id'                    => 'integer',
        'lender_type'               => 'string',
        'lender_name'               => 'string',
        'lender_logo_class'         => 'string',
        'loan_term'                 => 'string',
        'balloon_amount'            => 'decimal:2',
        'rate_range_from'           => 'decimal:2',
        'rate_range_to'             => 'decimal:2',
        'payment_range_from'        => 'decimal:2',
        'payment_range_to'          => 'decimal:2',
        'required_loan_amount'      => 'decimal:2',
        'loan_fees_amount'          => 'decimal:2',
        'total_loan_amount'         => 'decimal:2',
        'total_cost_range_from'     => 'decimal:2',
        'total_cost_range_to'       => 'decimal:2',
        'brokerage_commission_from' => 'decimal:2',
        'brokerage_commission_to'   => 'decimal:2',
        'origination_fee'           => 'decimal:2',
        'establishment_fee'         => 'decimal:2',
        'risk_fee'                  => 'decimal:2',
        'ppsr_fee'                  => 'decimal:2',
        'monthly_account_fee'       => 'decimal:2',
        'payment_terms'             => 'string',
        'base_rate'                 => 'decimal:2',
        'customer_rate'             => 'decimal:2',
        'brokerage_commission'      => 'decimal:2',
        'total_commission'          => 'decimal:2',
        'monthly_payment'           => 'decimal:2',
        'created_at'                => 'datetime',
        'updated_at'                => 'datetime',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'bid_lender_id';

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
            'bid'         => null,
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

    public function bid()
    {
        return $this->belongsTo('\App\Models\Application\Bid');
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public static function foreignKeyName()
    {
        return BidLender::FOREIGN_KEY_NAME;
    }
}
