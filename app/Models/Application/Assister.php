<?php

namespace App\Models\Application;

use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Values\Assister as AssisterSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assister extends Model
{
    use HasFactory;
    use CastsEnums;

    protected const FOREIGN_KEY_NAME = 'assister_id';

    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'slug' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getCasts()
    {
        return $this->casts;
    }

    public function assisterSubmissions(): HasMany
    {
        return $this->hasMany(AssisterSubmission::class);
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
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
}
