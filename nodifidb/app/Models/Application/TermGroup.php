<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class TermGroup extends Model
{
    protected $fillable = [
        'slug',
        'description',
        'source',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'              => 'integer',
        'slug'            => 'string',
        'description'     => 'string',
        'source'          => 'string',
    ];

    protected const FOREIGN_KEY_NAME = 'term_group_id';

    public function getRelated()
    {
        return [
            'terms' => null,
        ];
    }

    public function terms()
    {
        return $this->belongsToMany('\App\Models\Application\Term', 'term_term_group');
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
