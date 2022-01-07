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

    public const HTTP_METHOD_ACTIONS = [
        'post'   => 'create',
        'get'    => 'read',
        'patch'  => 'update',
        'delete' => 'delete',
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
            'roles' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'permission_role');
    }

    // * SCOPES -----------------------------------------

    /**
     * note:
     * * reference: https://laravel.com/docs/6.x/eloquent#query-scopes.
     */
    public function scopeSearch($query, $actions, $levels, $resources)
    {
        $this->searchPermission('action', $actions, $query);
        $this->searchPermission('level', $levels, $query);
        $this->searchPermission('resource', $resources, $query);

        return $query;
    }

    public function scopeResource($query, $resources)
    {
        return $this->searchPermission('resource', $resources, $query);
    }

    public function scopeAction($query, $actions)
    {
        return $this->searchPermission('action', $actions, $query);
    }

    public function scopeLevel($query, $levels)
    {
        return $this->searchPermission('level', $levels, $query);
    }

    private function searchPermission($type, $data, $query)
    {
        return $query->when($data, function ($query, $data) use ($type) {
            $condition = is_array($data) ? 'whereIn' : 'where';
            $query->$condition($type, $data);
        });
    }

    // * ------------------------------------------------

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
