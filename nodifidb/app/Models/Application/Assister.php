<?php

namespace App\Models\Application;

use App\Models\Concerns\CastsEnums;
use Illuminate\Database\Eloquent\Model;
use App\Nodifi\Enum\Values\Assister as AssisterSlug;

class Assister extends Model
{
    use CastsEnums;
    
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

    /**
     * @throws \BadMethodCallException
     */
    public function getSlugAttribute(): ?AssisterSlug
    {
        return $this->getEnum(AssisterSlug::class, $this->attributes['slug']);
    }

}
