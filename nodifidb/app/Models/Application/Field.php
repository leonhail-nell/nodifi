<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    //No mass assignment.
    protected $fillable = [
        'resource',
        'name',
        'label',
    ];

    protected $casts = [
        'id'         	=> 'string',
        'resource'	    => 'string',
        'name'       	=> 'string',
        'label'       	=> 'string',
        'created_at' 	=> 'datetime',
        'updated_at' 	=> 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'field_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'validations'      => null,
            'validationRules'  => 'validation-rules',
            'flows'            => null,
        ];
    }

    public function validations()
    {
        return $this->hasMany('\App\Models\Application\Validation');
    }

    public function validationRules()
    {
        return $this->hasMany('\App\Models\Application\ValidationRule');
    }

    public function flows()
    {
        return $this->belongsToMany('\App\Models\Flex\Flow', 'field_flx1_flow');
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
