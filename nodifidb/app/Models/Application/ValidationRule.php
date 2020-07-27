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

    public function validations()
    {
        return $this->hasMany('\App\Models\Application\Validation');
    }
    
    public function field()
    {
        return $this->belongsTo('\App\Models\Application\Field');
    }
    
    public function flows()
    {
        return $this->belongsToMany('\App\Models\Flex\Flow','flx1_flow_validation_rule');
    }
}
