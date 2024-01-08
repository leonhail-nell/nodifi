<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TermGroup extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected const FOREIGN_KEY_NAME = 'term_group_id';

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
        'id' => 'string',
        'slug' => 'string',
        'description' => 'string',
        'source' => 'string',
    ];

    public function getRelated()
    {
        return [
            'terms' => null,
        ];
    }

    public function terms(): BelongsToMany
    {
        return $this->belongsToMany(Term::class, 'term_term_group');
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
