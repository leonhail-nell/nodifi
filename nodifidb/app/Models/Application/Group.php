<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = [
        'name',
        'group_type',
        'can_own_applications',
    ];
    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                    => 'integer',
        'name'                  => 'string',
        'slug'                  => 'string',
        'group_type'            => 'string',
        'can_own_applications'  => 'integer',
        'parent_id'             => 'integer',
        'organisation_id'       => 'integer',
        'active_theme_id'       => 'integer',
        'active_email_theme_id' => 'integer',
        'created_at'            => 'datetime',
        'updated_at'            => 'datetime',
    ];

    // default `type`
    public $type = 'groups';
    // base `route`
    public $baseRoute = 'groups';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'group_id';

    const EVENTS = [
        'created' => 'groups.created',
        'updated' => 'groups.updated',
        'deleted' => 'groups.deleted',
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
            'users'             => null,
            'applications'      => null,
            // 'creator'           => null,
            'themes'            => null,
            'activeTheme'       => 'active-theme',
            'organisation'      => null,
            'parent'            => null,
            'children'          => null,
            'eventLogs'         => 'event-logs',
            'activeEmailTheme' => 'active-email-theme',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function users()
    {
        return $this->belongsToMany('\App\User', 'group_user');
    }

    public function applications()
    {
        return $this->hasMany('\App\Models\Application\Application');
    }

    // public function creator()
    // {
    //     return $this->belongsTo('\App\User', 'created_by_user_id');
    // }

    public function themes()
    {
        return $this->belongsToMany('\App\Models\Application\Theme', 'group_theme');
    }

    public function activeTheme()
    {
        return $this->belongsTo('\App\Models\Application\Theme');
    }

    public function organisation()
    {
        return $this->belongsTo('\App\Models\Application\Organisation');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function eventLogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public function activeEmailTheme()
    {
        return $this->belongsTo('\App\Models\Application\Theme');
    }

    public static function foreignKeyName()
    {
        return Group::FOREIGN_KEY_NAME;
    }

    public function canOwnApps()
    {
        return $this->can_own_applications === 1;
    }
}
