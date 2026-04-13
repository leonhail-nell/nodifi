<?php

namespace App\Models\Application;

use App\Enums\TermSlug;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Term extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected const FOREIGN_KEY_NAME = 'term_id';

    /** @var list<string> */
    protected $fillable = [
        'slug',
        'description',
        'content',
    ];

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

    public function scopeForGroup($query, string $groupSlug): ?Collection
    {
        return $query->whereHas('termGroups', fn ($q) => $q->where('slug', $groupSlug))->get();
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return BelongsToMany<TermGroup, $this>
     */
    public function termGroups(): BelongsToMany
    {
        return $this->belongsToMany(TermGroup::class, 'term_term_group');
    }

    public function scopeForSlug(Builder $query, TermSlug $slug): void
    {
        $query->where('slug', $slug->value);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'slug' => 'string',
            'description' => 'string',
            'content' => 'string',
        ];
    }
}
