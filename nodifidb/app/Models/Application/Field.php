<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    //No mass assignment.
    protected $fillable = [];
    
    protected $casts = [];
    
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
    protected $fillable = [
        'record_type',
        'name',
        'label'
    ];
}
