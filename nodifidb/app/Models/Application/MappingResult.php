<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class MappingResult extends Model
{
    protected $fillable = [
        'output'
    ];
    
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'mapping_result_id';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'             => 'string',
        'application_id' => 'integer',
        'mapping_id'     => 'string',
        'output'         => 'string'
    ];


    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'mappings' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }
    
    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }
    
    public function mappings()
    {
        return $this->belongsTo('\App\Models\Application\Mapping');
    }
}
