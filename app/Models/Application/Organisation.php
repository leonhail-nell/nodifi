<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Organisation extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'organisation_id';

    // No mass assignment.
    protected $fillable = [
        'name',
        'slug',
    ];

    // The 'data' field is json data.
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'slug' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function scopeSlug($query, $slug)
    {
        return $query->where('slug', $slug)->value('id');
    }
}
