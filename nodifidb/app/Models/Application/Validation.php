<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use App\Nodifi\ValidationEngine\ValidationEngine;

class Validation extends Model
{
    // No mass assignment.
    protected $fillable = [];

    protected $casts = [
        'id'                 => 'integer',
        'field_id'           => 'string',
        'validatable_type'   => 'string',
        'validatable_id'     => 'integer',
        'application_id'     => 'integer',
        'validation_rule_id' => 'string',
        'rule_resource'      => 'string',
        'rule_name'          => 'string',
        'rule_level'         => 'string',
        'status'             => 'string',
        'passed'             => 'boolean',
        'message'            => 'string',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];

    static $excludeFromSchemaAttributes = [
        'validatable_type'
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'validation_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'    => null,
            'validationRule' => 'validation-rule',
            'field'          => null,
            'validatable'    => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public function validationRule()
    {
        return $this->belongsTo('\App\Models\Application\ValidationRule');
    }

    public function field()
    {
        return $this->belongsTo('\App\Models\Application\Field');
    }

    public function validatable()
    {
        return $this->morphTo();
    }

    public static function foreignKeyName()
    {
        return Validation::FOREIGN_KEY_NAME;
    }
}
