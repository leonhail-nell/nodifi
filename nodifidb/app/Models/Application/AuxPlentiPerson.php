<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class AuxPlentiPerson extends Model
{
    protected $fillable = [
        'residency',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'              => 'integer',
        'personable_id'   => 'integer',
        'personable_type' => 'string',
        'residency'       => 'string',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];
    
    static $excludeFromSchemaAttributes = [
        'personable_type'
    ];

    // default `type`
    public $type = 'aux_plenti_people';
    // base `route`
    public $baseRoute = 'aux_plenti_people';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'aux_plenti_person_id';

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
            'person'        => null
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
    
    public function person()
    {
        return $this->belongsTo('\App\Models\Application\Person');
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
