<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class LenderSub extends Model
{
    protected $fillable = [
        'name',
        'external_reference'
    ];


    /**
    * The attributes that should be cast to native types.
    *
    * @var array
    */
   protected $casts = [
       'id'                    => 'integer',
       'name'                  => 'string',
       'external_reference'    => 'string',
       'created_at'            => 'datetime',
       'updated_at'            => 'datetime',
   ];

    // default `type`
    public $type = 'lender_subs';
    // base `route`
    public $baseRoute = 'lender_subs';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lender_sub_id';

     /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'       => null
         
        ];
    }

    // Relationships

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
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
