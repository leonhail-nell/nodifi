<?php

namespace App\Models\Application\Auxiliary\Plenti;

use App\Models\Application\Auxiliary\AuxModel;

class Income extends AuxModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}plenti_incomes';

    protected $fillable = [
        'industry',
        'occupation',
        'partner_employed',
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
       'partner_employed'                      => 'integer',
       'created_at'                            => 'datetime',
       'updated_at'                            => 'datetime',
   ];

    // default `type`
    public $type = '{prefix}plenti_incomes';
    // base `route`
    public $baseRoute = '{prefix}plenti_incomes';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'income_id';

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
            'income'            => null,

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
