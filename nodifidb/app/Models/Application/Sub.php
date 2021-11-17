<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Sub extends Model
{
    protected $fillable = [
        'application_id',
        'primary_applicant_name',
        'application_type',
        'status',
        'stage',
        'required_loan_amount',
        'application_number',
        'sf_lead',
        'sf_scenario',
        'sf_opportunity',
        'credit_officer_name',
        'settlement_officer_name',
        'sale_type',
        'purchase_type',
        'purchase_sub_type',
        'lender',
        'loan_reference',
        'loan_product',
        'loan_term',
        'new_used',
        'vehicle_purchase_price',
        'cash_deposit',
        'trade_in_amount',
        'payout_amount',
        'quoted_bank_fees',
        'balloon',
        'origination_fee',
        'regular_monthly_payment',
        'payment_frequency',
        'total_amount_financed',
        'base_rate',
        'loan_rate',
        'brokerage_inc_gst',
        'settlement_date',
        'application_created_date',
        'approval_date',
        'total_income',
        'total_expenses',
        'total_surplus',
        'total_assets',
        'total_liabilities',
        'total_net_position',
        'settlement_docs_req',
        'approval_conditions',
        'closed_date',
        'payment_terms',
        'unsecured_loan_reason',
        'total_bank_fees',
        'purchase_condition',
        'year_of_manufacture',
        'make',
        'model',
        'variant',
        'nvic',
        'purchase_price',
        'deposit',
        'trade_in_value',
        'is_tnf'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                               => 'integer',
        'application_id'                   => 'integer',
        'primary_applicant_name'           => 'string',
        'application_type'                 => 'string',
        'status'                           => 'string',
        'stage'                            => 'string',
        'required_loan_amount'             => 'double',
        'application_number'               => 'string',
        'sf_lead'                       => 'string',
        'sf_scenario'                   => 'string',
        'sf_opportunity'                => 'string',
        'credit_officer_name'              => 'string',
        'settlement_officer_name'          => 'string',
        'sale_type'                        => 'string',
        'purchase_type'                    => 'string',
        'purchase_sub_type'                => 'string',
        'lender'                           => 'string',
        'loan_reference'                   => 'string',
        'loan_product'                     => 'string',
        'loan_term'                        => 'string',
        'new_used'                         => 'string',
        'vehicle_purchase_price'           => 'integer',
        'cash_deposit'                     => 'integer',
        'trade_in_amount'                  => 'integer',
        'payout_amount'                    => 'integer',
        'quoted_bank_fees'                 => 'double',
        'balloon'                          => 'integer',
        'origination_fee'                  => 'double',
        'regular_monthly_payment'          => 'double',
        'payment_frequency'                => 'string',
        'total_amount_financed'            => 'double',
        'base_rate'                        => 'decimal:2',
        'loan_rate'                        => 'decimal:2',
        'brokerage_inc_gst'                => 'double',
        'settlement_date'                  => 'datetime:Y-m-d',
        'application_created_date'         => 'datetime:Y-m-d',
        'approval_date'                    => 'datetime:Y-m-d',
        'total_income'                     => 'double',
        'total_expenses'                   => 'double',
        'total_surplus'                    => 'double',
        'total_assets'                     => 'double',
        'total_liabilities'                => 'double',
        'total_net_position'               => 'double',
        'approval_conditions'              => 'string',
        'settlement_docs_req'              => 'string',
        'closed_date'                      => 'datetime:Y-m-d',
        'payment_terms'                    => 'string',
        'unsecured_loan_reason'            => 'string',
        'total_bank_fees'                  => 'double',
        'purchase_condition'               => 'string',
        'year_of_manufacture'              => 'string',
        'make'                             => 'string',
        'model'                            => 'string',
        'variant'                          => 'string',
        'nvic'                             => 'string',
        'purchase_price'                   => 'double',
        'deposit'                          => 'double',
        'is_tnf'                           => 'integer',
        'trade_in_value'                   => 'double',
        'created_at'                       => 'datetime',
        'updated_at'                       => 'datetime'
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'sub_id';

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
            'validations' => null
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return validations attached
     */

    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public static function foreignKeyName()
    {
        return Sub::FOREIGN_KEY_NAME;
    }
}
