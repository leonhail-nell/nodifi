<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class AuxPlentiIncome extends Model
{
    protected $fillable = [
        'industry',
        'occupation'
    ];


    /**
    * The attributes that should be cast to native types.
    *
    * @var array
    */
   protected $casts = [
       'id'                                    => 'integer',
       'industry'                              => 'string',
       'occupation'                            => 'string',
       'created_at'                            => 'datetime',
       'updated_at'                            => 'datetime',
   ];

    // default `type`
    public $type = 'aux_plenti_incomes';
    // base `route`
    public $baseRoute = 'aux_plenti_incomes';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'aux_plenti_income_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'      => null,
            'income'           => null,
         
        ];
    }
   
    // Relationships

    /**
     * Return application this person belongs to
     */
    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public function income()
    {
        return $this->belongsTo('\App\Models\Application\Income');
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
