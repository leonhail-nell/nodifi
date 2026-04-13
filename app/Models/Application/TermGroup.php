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

    /** @var list<string> */
    protected $fillable = [
        'slug',
        'description',
        'source',
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function getRelated()
    {
        return [
            'terms' => null,
        ];
    }

    /**
     * @return BelongsToMany<Term, $this>
     */
    public function terms(): BelongsToMany
    {
        return $this->belongsToMany(Term::class, 'term_term_group');
    }

    public function getCasts()
    {
        return $this->casts;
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
            'source' => 'string',
        ];
    }
}
