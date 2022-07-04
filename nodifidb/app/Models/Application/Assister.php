<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Assister extends Model
{
    protected $fillable = [
        'name',
        'slug'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'         => 'integer',
        'name'       => 'string',
        'slug'       => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'assister_id';

    public function getCasts()
    {
        return $this->casts;
    }

    public function assisterSubmissions()
    {
        return $this->hasMany('\App\Models\Application\AssisterSubmission');
    }

    public static function foreignKeyName()
    {
        return Self::FOREIGN_KEY_NAME;
    }

    public function getRelated()
    {
        return [
            'assisterSubmissions' => 'assister-submissions',
        ];
    }

    

}
