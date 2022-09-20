<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Commitment extends Model
{
    protected $fillable = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                       => 'integer',
        'committer_user_id'        => 'integer',
        'application_id'           => 'integer',
        'created_at'               => 'datetime',
        'updated_at'               => 'datetime',
    ];

    public static $excludeFromSchemaAttributes = [
        'commitmentable_type',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'commitment_id';

    const EVENTS = [
        'created'   => 'commitments.created',
    ];

    public static function scopeTermsForGroup($query, string $groupSlug): ?self
    {
        return $query->whereHas('terms.termGroups', fn ($q) => $q->where('slug', $groupSlug))
                ->with('terms')->first();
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
            'application'         => null,
            'terms'               => null,
            'committedPeople'     => 'committed-people',
            'committedBusinesses' => 'committed-businesses',
            'committedUsers'      => 'committed-users',
            'committer'           => null,
        ];
    }

    // Relationships

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public function terms()
    {
        return $this->belongsToMany('\App\Models\Application\Term', 'commitment_term');
    }

    public function committedPeople()
    {
        return $this->morphedByMany('\App\Models\Application\Person', 'commitmentable');
    }

    public function committedBusinesses()
    {
        return $this->morphedByMany('\App\Models\Application\Business', 'commitmentable');
    }

    public function committedUsers()
    {
        return $this->morphedByMany('\App\User', 'commitmentable');
    }

    public function committer()
    {
        return $this->belongsTo('\App\User', 'committer_user_id', 'id');
    }

    // ---------------------------------------------

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return SELF::FOREIGN_KEY_NAME;
    }
}
