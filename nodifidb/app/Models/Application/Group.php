<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = [
        'slug',
        'name'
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
        'id'              => 'integer',
        'name'            => 'string',
        'slug'            => 'string',
        'organisation_id' => 'integer',
        'active_theme_id' => 'integer',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    // default `type`
    public $type = 'groups';
    // base `route`
    public $baseRoute = 'groups';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'group_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'users'        => null,
            'applications' => null,
            // 'creator'      => null,
            'themes'       => null,
            'activeTheme'  => 'active-theme',
            'organisation' => null,
            'eventLogs'    => 'event-logs'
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

    public function eventLogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public static function foreignKeyName()
    {
        return Group::FOREIGN_KEY_NAME;
    }
}
