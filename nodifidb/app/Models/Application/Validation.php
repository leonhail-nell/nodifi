<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use App\Nodifi\ValidationEngine\ValidationEngine;

class Validation extends Model
{
    // No mass assignment.
    protected $fillable = [];

    protected $casts = [];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'validation_id';

    public function getRelated()
    {
        return [
            'application'    => null,
            'validationRule' => 'validation-rule',
            'field'          => null,
            'validatable'    => 'record',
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
    
    /* 
	*
	* short cuts 
	*
	*/
    
    public static function passed() {
	    
		return Validation::where('status', ValidationEngine::status200())->where('passed', 1);
    }
    
    public static function failed() {
	    
		return Validation::where('status', ValidationEngine::status200())->where('passed', 0);
    }
    
    public static function errors() {
	    
		return Validation::where('status', '!=', ValidationEngine::status200());
    }
}
