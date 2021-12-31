<?php

namespace App\Models\Application\Auxiliary\NowFinance;

use App\Models\Application\Auxiliary\AuxModel;

class Expense extends AuxModel
{
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}now_finance_expenses";
    
    protected $fillable = [
        'accommodations_payed_by_partner',
        'living_expenses_payed_by_partner'
    ];


    /**
    * The attributes that should be cast to native types.
    *
    * @var array
    */
   protected $casts = [
       'id'                                    => 'integer',
       'accommodations_payed_by_partner'       => 'string',
       'living_expenses_payed_by_partner'      => 'string',
       'created_at'                            => 'datetime',
       'updated_at'                            => 'datetime',
   ];

    // default `type`
    public $type = '{prefix}now_finance_expenses';
    // base `route`
    public $baseRoute = '{prefix}now_finance_expenses';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'expense_id';

     /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'       => null,
            'expense'            => null
         
        ];
    }

    // Relationships

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }
    
    public function expense()
    {
        return $this->belongsTo('\App\Models\Application\Expense');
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
