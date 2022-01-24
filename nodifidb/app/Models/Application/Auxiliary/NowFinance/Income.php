<?php

namespace App\Models\Application\Auxiliary\NowFinance;

use App\Models\Application\Auxiliary\AuxModel;

class Income extends AuxModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}now_finance_incomes';

    protected $fillable = [
        'partner_employed',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
       'id'                   => 'integer',
       'partner_employed'     => 'boolean',
       'created_at'           => 'datetime',
       'updated_at'           => 'datetime',
   ];

    // default `type`
    public $type = '{prefix}now_finance_incomes';
    // base `route`
    public $baseRoute = '{prefix}now_finance_incomes';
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
            'expense'            => null,

        ];
    }

    // Relationships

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
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }
}
