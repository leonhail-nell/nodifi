<?php

namespace App\Models\Application;

use App\Enums\TermSlug;
use App\Models\Model;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Commitment extends Model
{
    use HasFactory;
    use HasSnowflakes;

    const EVENTS = [
        'created' => 'commitments.created',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'commitment_id';

    public static $excludeFromSchemaAttributes = [
        'commitmentable_type',
    ];

    /** @var list<string> */
    protected $fillable = [
        'committer_user_id',
        'application_id',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'committer_user_id' => 'string',
        'application_id' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function scopeTermsForGroup($query, string $groupSlug): ?self
    {
        return $query
            ->whereHas('terms.termGroups', fn ($q) => $q->where('slug', $groupSlug))
            ->with('terms')
            ->first();
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    /*
     * ****************************************
     ! ADD RELATIONSHIPS IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'terms' => null,
            'committedPeople' => 'committed-people',
            'committedBusinesses' => 'committed-businesses',
            'committedUsers' => 'committed-users',
            'committer' => null,
        ];
    }

    // Relationships
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Term, $this>
     */
    public function terms(): BelongsToMany
    {
        return $this->belongsToMany(Term::class, 'commitment_term');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Person, $this>
     */
    public function committedPeople(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'commitmentable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Business, $this>
     */
    public function committedBusinesses(): MorphToMany
    {
        return $this->morphedByMany(Business::class, 'commitmentable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\User, $this>
     */
    public function committedUsers(): MorphToMany
    {
        return $this->morphedByMany(User::class, 'commitmentable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function committer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'committer_user_id', 'id');
    }

    // ---------------------------------------------

    public function getCasts()
    {
        return $this->casts;
    }

    public function hasTerm(TermSlug ...$slugs): bool
    {
        return $this
            ->terms
            ->contains(fn ($term) => in_array($term->slug, array_column($slugs, 'value')));
    }
}
