<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    //No mass assignment.
    protected $fillable = [
        'record_type',
        'name',
        'label'
    ];

    protected $casts = [
        'id'                           => 'integer',
        'record_type'                  => 'string',
        'name'                         => 'string',
        'label'                        => 'string',
        'created_at'                   => 'datetime',
        'updated_at'                   => 'datetime',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'field_id';

    public function getRelated()
    {
        return [
            'validations'     => null,
            'validationRules' => 'validation-rules',
            'flows'           => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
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
        return $this->belongsToMany('\App\Models\Flex\Flow','field_flx1_flow');
    }

    public static function foreignKeyName()
    {
        return SELF::FOREIGN_KEY_NAME;
    }
}
