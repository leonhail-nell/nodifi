<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    protected $fillable = [
        'content',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'              => 'integer',
        'term_group_id'   => 'integer',
        'content'         => 'string',
    ];

    protected const FOREIGN_KEY_NAME = 'term_id';
    

    public function getCasts()
    {
        return $this->casts;
    }

    public function termGroups()
    {
        return $this->belongsTo('\App\Models\Application\TermGroup');
    }

    public static function getRelated()
    {
        return [
            'termGroups' => null
        ];
    }


    public static function foreignKeyName()
    {
        return Self::FOREIGN_KEY_NAME;
    }
}
