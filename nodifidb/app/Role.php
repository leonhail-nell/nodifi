<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public $incrementing = false;

    protected $fillable = [
        'name',
    ];

    //protected $table = 'approles';

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'   => 'string',
        'name' => 'string',
    ];

    // default `type`
    public $type = 'roles';
    // base `route`
    public $baseRoute = 'roles';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'role_id';

    public function getRelated()
    {
        return [
            'users'       => null,
            'permissions' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function users()
    {
        return $this->belongsToMany('\App\User');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission');
    }

    // * SCOPES -----------------------------------------
    /**
     * note:
     * * reference: https://laravel.com/docs/6.x/eloquent#query-scopes
     */

    public function scopeBasePermissions($query, $actions, $resources, $levels = null)
    {
        $filter = function($query) use ($actions, $resources, $levels)
        {
            if (is_array($actions) || strtolower($actions) != 'crud')
            {
                $actionCondition = is_array($actions) ? 'whereIn' : 'where';
                $query->$actionCondition('action', $actions);
            }

            if ($levels)
            {
                $levelCondition = is_array($levels) ? 'whereIn' : 'where';
                $query->$levelCondition('level', $levels);
            }

            $resourceCondition = is_array($resources) ? 'whereIn' : 'where';
            $query->$resourceCondition('resource', $resources);

            return $query;
        };

        return $query->where('name', 'base')->whereHas('permissions', $filter);
    }

    // * ------------------------------------------------

    public static function foreignKeyName()
    {
        return Role::FOREIGN_KEY_NAME;
    }

}
