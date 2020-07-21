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
}
