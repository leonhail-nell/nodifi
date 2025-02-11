<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Organisation extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'organisation_id';

    // No mass assignment.
    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'name' => 'string',
        'slug' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'themes' => null,
            'groups' => 'groups',
        ];
    }

    public function themes(): HasMany
    {
        return $this->hasMany(Theme::class);
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }

    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(Application::class, Group::class);
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function scopeSlug($query, $slug)
    {
        return $query->where('slug', $slug)->value('id');
    }
}
