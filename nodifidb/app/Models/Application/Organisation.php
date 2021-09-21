<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    public $incrementing = false;

    // No mass assignment.
    protected $fillable = [];

    // The 'data' field is json data.
    protected $casts = [
        'id'              => 'integer',
        'name'            => 'string',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'organisation_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'themes'      => null,
            'users'       => null,
            'userSetting' => 'user-setting',
            'groups'      => 'groups',
        ];
    }

    public function themes()
    {
        return $this->hasMany('\App\Models\Application\Theme');
    }

    public function users()
    {
        return $this->hasMany('\App\User');
    }

    public function userSetting()
    {
        return $this->morphOne('\App\Models\Application\UserSetting', 'settingable');
    }

    public function groups()
    {
        return $this->hasMany('\App\Models\Application\Group');
    }

    public function applications()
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
}
