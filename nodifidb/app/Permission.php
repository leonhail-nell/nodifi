<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    public $incrementing = false;

    protected $fillable = [
        'resource',
        'action',
        'level',
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'         => 'string',
        'resource'   => 'string',
        'action'     => 'string',
        'level'      => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'permission_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'roles' => null
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }

    // * SCOPES -----------------------------------------
    /**
     * note:
     * * reference: https://laravel.com/docs/6.x/eloquent#query-scopes
     */

    public function scopeSearch($query, $actions, $levels, $resources)
    {
        if (is_array($actions) || strtolower($actions) != 'crud') {
            $actionCondition = is_array($actions) ? 'whereIn' : 'where';
            $query->$actionCondition('action', $actions);
        }

        $levelCondition = is_array($levels) ? 'whereIn' : 'where';
        $query->$levelCondition('level', $levels);

        $resourceCondition = is_array($resources) ? 'whereIn' : 'where';
        $query->$resourceCondition('resource', $resources);

        return $query;
    }

    public function scopeResource($query, $resources)
    {
        $condition = is_array($resources) ? 'whereIn' : 'where';

        return $query->$condition('resource', $resources);
    }

    public function scopeAction($query, $actions)
    {
        $condition = is_array($actions) ? 'whereIn' : 'where';

        return $query->$condition('action', $actions);
    }

    public function scopeLevel($query, $levels)
    {
        $condition = is_array($levels) ? 'whereIn' : 'where';

        return $query->$condition('level', $levels);
    }

    // * ------------------------------------------------

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
