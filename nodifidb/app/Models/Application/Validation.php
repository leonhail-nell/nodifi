<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Validation extends Model
{
    // No mass assignment.
    protected $fillable = [];

    protected $casts = [];

    public function getRelated()
    {
        return [
            'application'    => null,
            'validationRule' => 'validation-rule',
        ];
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public function validationRule()
    {
        return $this->belongsTo('\App\Models\Application\ValidationRule');
    }

    public function validatable()
    {
        return $this->morphTo();
    }
}
