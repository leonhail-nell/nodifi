<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Liability extends Model
{
    protected $fillable = [
        'kind_id',
        'amount_financed',
        'amount_owing',
        'credit_limit',
        'description_other',
        'end_date',
        'financial_institution',
        'interest_rate',
        'liability_description',
        'loan_account_number',
        'mortgage_structure',
        'other_institution',
        'to_be_paid_out',
        'lender_plenti_is_closed',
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
        'id'                         => 'integer',
        'kind_id'                    => 'string',
        'amount_financed'            => 'double',
        'amount_owing'               => 'double',
        'credit_limit'               => 'double',
        'description_other'          => 'string',
        'end_date'                   => 'datetime:Y-m-d',
        'financial_institution'      => 'string',
        'interest_rate'              => 'double',
        'liability_description'      => 'string',
        'loan_account_number'        => 'string',
        'mortgage_structure'         => 'string',
        'other_institution'          => 'string',
        'to_be_paid_out'             => 'string',
        'lender_plenti_is_closed'    => 'integer',
        'created_at'                 => 'datetime',
        'updated_at'                 => 'datetime',
    ];

    // default `type`
    public $type = 'liabilities';
    // base `route`
    public $baseRoute = 'liabilities';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'liability_id';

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
            'businesses'  => null,
            'people'      => null,
            'assets'      => null,
            'expenses'    => null,
            'kind'        => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return Application attached.
     */
    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return businesses attached.
     */
    public function businesses()
    {
        return $this->morphedByMany('\App\Models\Application\Business', 'liabilityable');
    }

    /**
     * Return people attached.
     */
    public function people()
    {
        return $this->morphedByMany('\App\Models\Application\Person', 'liabilityable');
    }

    /**
     * Return assets attached.
     */
    public function assets()
    {
        return $this->morphToMany('\App\Models\Application\Asset', 'assetable');
    }

    /**
     * Return expenses attached.
     */
    public function expenses()
    {
        return $this->morphToMany('\App\Models\Application\Expense', 'expenseable');
    }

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

    public static function foreignKeyName()
    {
        return Liability::FOREIGN_KEY_NAME;
    }
}
