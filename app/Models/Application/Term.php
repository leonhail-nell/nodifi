<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Term extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected const FOREIGN_KEY_NAME = 'term_id';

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
        'id' => 'string',
        'slug' => 'string',
        'description' => 'string',
        'content' => 'string',
    ];

    public function scopeForGroup($query, string $groupSlug): ?Collection
    {
        return $query->whereHas('termGroups', fn ($q) => $q->where('slug', $groupSlug))->get();
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function termGroups(): BelongsToMany
    {
        return $this->belongsToMany(TermGroup::class, 'term_term_group');
    }

    public static function getRelated()
    {
        return [
            'termGroups' => 'term-groups',
        ];
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
