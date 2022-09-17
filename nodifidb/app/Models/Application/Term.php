<?php

namespace App\Models\Application;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    protected $fillable = [
        'slug',
        'description',
        'content',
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
        'content'         => 'string',
    ];

    protected const FOREIGN_KEY_NAME = 'term_id';
    
    public function scopeForGroup($query, string $groupSlug): ?Collection
    {
        return $query->whereHas('termGroups', fn ($q) => $q->where('slug', $groupSlug))->get();
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function termGroups()
    {
        return $this->belongsToMany('\App\Models\Application\TermGroup', 'term_term_group');
    }

    public static function getRelated()
    {
        return [
            'termGroups' => 'term-groups',
        ];
    }

    public static function foreignKeyName()
    {
        return Self::FOREIGN_KEY_NAME;
    }
}
