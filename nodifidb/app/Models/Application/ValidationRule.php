<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class ValidationRule extends Model
{
    // No mass assignment.
    protected $fillable = [];

    // The 'data' field is json data.
    protected $casts = [
        'data' => 'array',
    ];
    
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'validation_rule_id';

    public function getRelated()
    {
        return [
            'validations' => null,
        ];
    }

    public function validations()
    {
        return $this->hasMany('\App\Models\Application\Validation');
    }
    
    public static function foreignKeyName()
    {
        return ValidationRule::FOREIGN_KEY_NAME;
    }
}
