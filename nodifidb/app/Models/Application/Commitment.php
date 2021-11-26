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
        'id'             => 'integer',
        'user_id'        => 'integer',
        'application_id' => 'integer',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    static $excludeFromSchemaAttributes = [
        'commitmentable_type'
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'commitment_id';

    const EVENTS = [
        'created'   => 'commitments.created'
    ];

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
            'terms'       => null,
            'committeds'  => null,
            'committer'   => null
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

    public function committeds()
    {
        return $this->morphTo('commitmentable');
    }

    public function committer()
    {
        return $this->belongsTo('\App\User', 'user_id', 'id');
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
