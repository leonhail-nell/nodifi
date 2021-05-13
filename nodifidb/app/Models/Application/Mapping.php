<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Mapping extends Model
{
    protected $fillable = [
        'method',
        'description'
    ];
    
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'mapping_id';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'            => 'string',
        'software_id'   => 'integer',
        'method'        => 'string',
        'description'   => 'string'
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
            'software' => null,
            'mappingResults' => "mapping-results",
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

    public function software()
    {
        return $this->belongsTo('\App\Models\Application\Software');
    }
    
    public function mappingResults()
    {
        return $this->hasMany('\App\Models\Application\MappingResult');
    }
}
