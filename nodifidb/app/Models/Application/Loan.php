<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'loan_type',
        'lead_purpose',
        'lead_loan_amount',
        'client_ideal_repayment',
        'requested_payment_frequency',
        'quoted_lender_selected',
        'quoted_term_months',
        'quoted_monthly_payments',
        'quoted_payment_terms',
        'quoted_naf',
        'quoted_balloon',
        'quoted_base_rate',
        'quoted_customer_rate',
        'quoted_broker_commission_inc_gst',
        'quoted_bank_fees',
        'quoted_broker_fee',
        'quoted_account_fee',
        'submission_comments',
        'sale_type',
        'sum_purchase_price',
        'bank_bsb_number',
        'bank_account_name',
        'bank_account_number',
        'personal_loan_reason',
        'requested_broker_fee',
        'requested_writing_rate',
        'customer_discount_rate',
        'quoted_results',
        'budgeted_payment_amount',
        'finance_for_business_purposes',
        'submit_to_lender',
        'lender_plenti_customer_reason',
        'lender_plenti_customer_reason_explanation',
        'lender_plenti_customer_paid_method_when_loan_due'
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                               => 'integer',
        'kind_id'                          => 'string',
        'loan_type'                        => 'string',
        'finance_for_business_purposes'    => 'string',
        'lead_purpose'                     => 'string',
        'lead_loan_amount'                 => 'double',
        'client_ideal_repayment'           => 'double',
        'requested_payment_frequency'      => 'string',
        'budgeted_payment_amount'          => 'double',
        'quoted_lender_selected'           => 'string',
        'quoted_term_months'               => 'string',
        'quoted_monthly_payments'          => 'double',
        'quoted_payment_terms'             => 'string',
        'quoted_naf'                       => 'double',
        'quoted_balloon'                   => 'double',
        'quoted_base_rate'                 => 'double',
        'quoted_customer_rate'             => 'double',
        'quoted_broker_commission_inc_gst' => 'double',
        'quoted_bank_fees'                 => 'double',
        'quoted_broker_fee'                => 'double',
        'quoted_account_fee'               => 'double',
        'submission_comments'              => 'string',
        'sale_type'                        => 'string',
        'sum_purchase_price'               => 'double',
        'bank_bsb_number'                  => 'string',
        'bank_account_name'                => 'string',
        'bank_account_number'              => 'string',
        'personal_loan_reason'             => 'string',
        'requested_broker_fee'             => 'double',
        'requested_writing_rate'           => 'decimal:2',
        'customer_discount_rate'           => 'decimal:2',
        'quoted_results'                   => 'string',
        'submit_to_lender'                 => 'string',
        'lender_plenti_customer_reason'    => 'string',
        'lender_plenti_customer_reason_explanation'   => 'string',
        'lender_plenti_customer_paid_method_when_loan_due'  => 'string',
        'created_at'                       => 'datetime',
        'updated_at'                       => 'datetime',
    ];

    // default `type`
    public $type = 'loans';
    // base `route`
    public $baseRoute = 'loans';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'loan_id';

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
            // ! [FLEX1-569]
            // 'businesses'  => null,
            // 'people'      => null,
            // 'references'  => null,
            'kind'        => null,
            'childParts'  => 'child-parts',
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
     * Return businesses attached as children to this loan.
     */
    // ! [FLEX1-569]
    // public function businesses()
    // {
    //     return $this->morphToMany('\App\Models\Application\Business', 'businessable')
    //         ->withPivot('role_id');
    // }

    /**
     * Return people attached as children to this loan.
     */
    // ! [FLEX1-569]
    // public function people()
    // {
    //     return $this->morphToMany('\App\Models\Application\Person', 'personable')
    //         ->withPivot('role_id');
    // }

    /**
     * Return references attached as children to this loan.
     */
    // ! [FLEX1-569]
    // public function references()
    // {
    //     return $this->morphToMany('\App\Models\Application\Reference', 'referenceable')
    //         ->withPivot('role_id');
    // }

    /**
     * Return kind attached.
     */
    public function kind()
    {
        return $this->belongsTo('\App\Models\Application\Kind');
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public function childParts()
    {
        return $this->morphMany('App\Models\Application\Part', 'parent_partable');
    }

    public static function foreignKeyName()
    {
        return Loan::FOREIGN_KEY_NAME;
    }
}
