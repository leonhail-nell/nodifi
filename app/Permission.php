<?php

namespace App;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table(keyType: 'string', incrementing: false)]
class Permission extends Model
{
    public const HTTP_METHOD_ACTIONS = [
        'post' => 'create',
        'get' => 'read',
        'patch' => 'update',
        'delete' => 'delete',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'permission_id';

    /** @var list<string> */
    protected $fillable = [
        'resource',
        'action',
        'level',
    ];

    // * ------------------------------------------------

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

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

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'resource' => 'string',
            'action' => 'string',
            'level' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    private function searchPermission($type, $data, $query)
    {
        return $query->when($data, function ($query, $data) use ($type) {
            $condition = is_array($data) ? 'whereIn' : 'where';
            $query->$condition($type, $data);
        });
    }
}
