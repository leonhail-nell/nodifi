<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Software extends Model
{
    
    public $timestamps = false;
    
    protected $fillable = [
        'name',
        'description'
    ];
    
    protected $table = 'softwares';
    
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'software_id';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'          => 'integer',
        'name'        => 'string',
        'description' => 'string'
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
            'mappings' => null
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

    public function mappings()
    {
        return $this->hasMany('\App\Models\Application\Mapping');
    }
}
