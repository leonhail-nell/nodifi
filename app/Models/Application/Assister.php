<?php

namespace App\Models\Application;

use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Values\Assister as AssisterSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assister extends Model
{
    use CastsEnums;
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'assister_id';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'slug',
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return HasMany<AssisterSubmission, $this>
     */
    public function assisterSubmissions(): HasMany
    {
        return $this->hasMany(AssisterSubmission::class);
    }

    public function getRelated()
    {
        return [
            'assisterSubmissions' => 'assister-submissions',
        ];
    }

    public function scopeSlug($query, $slug)
    {
        return $query->where('slug', $slug)->first();
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getSlugAttribute(): ?AssisterSlug
    {
        return $this->getEnum(AssisterSlug::class, $this->attributes['slug']);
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
            'name' => 'string',
            'slug' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
