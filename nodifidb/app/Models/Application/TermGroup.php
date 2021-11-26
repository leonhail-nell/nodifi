<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class TermGroup extends Model
{
    protected $fillable = [
        'slug',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'              => 'integer',
        'slug'         => 'string',
    ];

    protected const FOREIGN_KEY_NAME = 'termgroup_id';
    
    public function getRelated()
    {
        return [
            //...
            'terms' => null,
            //...
        ];
    }

    public function terms()
{
    return $this->hasMany('\App\Models\Application\Term');
}

    public function getCasts()
    {
        return $this->casts;
    }


    public static function foreignKeyName()
    {
        return Self::FOREIGN_KEY_NAME;
    }
}
