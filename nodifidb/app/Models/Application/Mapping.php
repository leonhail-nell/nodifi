<?php

namespace App\Models\Application;

use App\Models\Model;

class Mapping extends Model
{
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'mapping_id';

    protected $fillable = [
        'method',
        'description',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'software_id' => 'integer',
        'method' => 'string',
        'description' => 'string',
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
            'mappingResults' => 'mapping-results',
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
        return $this->belongsTo(Software::class);
    }

    public function mappingResults()
    {
        return $this->hasMany(MappingResult::class);
    }
}
