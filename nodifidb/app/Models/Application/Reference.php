<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Reference extends Model
{
    protected $fillable = [
        'kind_id',
        'name',
        'business_name',
        'email',
        'is_business',
        'phone',
        'date',
        'relationship'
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
        'id'             => 'integer',
        'application_id' => 'integer',
        'kind_id'        => 'string',
        'person_id'      => 'integer',
        'address_id'     => 'integer',
        'name'           => 'string',
        'business_name'  => 'string',
        'email'          => 'string',
        'is_business'    => 'string',
        'phone'          => 'string',
        'date'           => 'datetime:Y-m-d',
        'relationship'   => 'string',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    // default `type`
    public $type = 'references';
    // base `route`
    public $baseRoute = 'references';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'reference_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'  => null,
            // ! [FLEX1-569]
            // 'parentLoans'  => 'parent-loans',
            'address'      => null,
            'person'       => null,
            'kind'         => null,
            'validations'  => null,
            'parentParts'  => 'parent-parts',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return Application attached
     */

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return loans attached as parents to this person
     */
    // ! [FLEX1-569]
    // public function parentLoans()
    // {
    //     return $this->morphedByMany('\App\Models\Application\Loan', 'referenceable')
    //         ->withPivot('role_id');
    // }

    public function address()
    {
        return $this->belongsTo('\App\Models\Application\Address');
    }

    public function person()
    {
        return $this->belongsTo('\App\Models\Application\Person');
    }

    /**
     * Return kind attached
     */

    public function kind()
    {
        return $this->belongsTo('\App\Models\Application\Kind');
    }

    /**
     * Return validations attached
     */

    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public function parentParts() {
        return $this->morphMany('App\Models\Application\Part', 'child_partable');
    }

    public static function foreignKeyName()
    {
        return Reference::FOREIGN_KEY_NAME;
    }

}
