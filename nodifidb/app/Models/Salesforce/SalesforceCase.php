<?php

namespace App\Models\Salesforce;

use Illuminate\Database\Eloquent\Model;

class SalesforceCase extends SalesforceModel
{
    protected $fillable = [
        'application_id',
        'account_name',
        'application_type',
        'status',
        'stage',
        'required_loan_amount',
        'case_number',
        'case_owner_name',
        'settlor_name',
        'sale_type',
        'asset_type',
        'asset_sub_type',
        'lender',
        'loan_reference',
        'loan_product',
        'loan_term',
        'origination_fee',
        'regular_monthly_payment',
        'requested_payment_frequency',
        'total_amount_financed',
        'base_rate',
        'loan_rate',
        'brokerage_inc_gst',
        'settlement_date',
        'case_created_date',
        'approval_date',
        'total_income',
        'total_expenses',
        'total_surplus',
        'total_assets',
        'total_liabilities',
        'total_net_position',
        'approval_conditions',
        'settlement_docs_req'
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}cases";

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                               => 'integer',
        'application_id'                   => 'integer',
        'account_name'                     => 'string',
        'application_type'                 => 'string',
        'status'                           => 'string',
        'stage'                            => 'string',
        'required_loan_amount'             => 'double',
        'case_number'                      => 'string',
        'case_owner_name'                  => 'string',
        'settlor_name'                     => 'string',
        'sale_type'                        => 'string',
        'asset_type'                       => 'string',
        'asset_sub_type'                   => 'string',
        'lender'                           => 'string',
        'loan_reference'                   => 'string',
        'loan_product'                     => 'string',
        'loan_term'                        => 'string',
        'origination_fee'                  => 'double',
        'regular_monthly_payment'          => 'double',
        'requested_payment_frequency'      => 'string',
        'total_amount_financed'            => 'double',
        'base_rate'                        => 'decimal:2',
        'loan_rate'                        => 'decimal:2',
        'brokerage_inc_gst'                => 'double',
        'settlement_date'                  => 'datetime:Y-m-d',
        'case_created_date'                => 'datetime:Y-m-d',
        'approval_date'                    => 'datetime:Y-m-d',
        'total_income'                     => 'double',
        'total_expenses'                   => 'double',
        'total_surplus'                    => 'double',
        'total_assets'                     => 'double',
        'total_liabilities'                => 'double',
        'total_net_position'               => 'double',
        'approval_conditions'              => 'string',
        'settlement_docs_req'              => 'string',
        'created_at'                       => 'datetime',
        'updated_at'                       => 'datetime'
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'salesforce_case_id';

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
        return SalesforceCase::FOREIGN_KEY_NAME;
    }
}
