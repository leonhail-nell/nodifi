<?php

namespace App\Models\Application\Auxiliary\Plenti;

use App\Models\Application\Auxiliary\AuxModel;

class Loan extends AuxModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}plenti_loans";
    
    protected $fillable = [
        'customer_reason',
        'customer_reason_explanation',
        'customer_paid_method_when_loan_due',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                                    => 'integer',
        'customer_reason'                       => 'string',
        'customer_reason_explanation'           => 'string',
        'customer_paid_method_when_loan_due'    => 'string',
        'created_at'                            => 'datetime',
        'updated_at'                            => 'datetime',
    ];

    // default `type`
    public $type = '{prefix}plenti_loans';
    // base `route`
    public $baseRoute = '{prefix}plenti_loans';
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
            'application'   => null,
            'loan'          => null
        ];
    }

    // Relationships

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }
    
    public function loan()
    {
        return $this->belongsTo('\App\Models\Application\Loan');
    }

    // ---------------------------------------------

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return SELF::FOREIGN_KEY_NAME;
    }


    /**
     * Return validations attached
     */

    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }
}
