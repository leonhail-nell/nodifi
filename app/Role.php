<?php

namespace App;

use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'role_id';

    public $incrementing = false;

    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    // default `type`
    public $type = 'roles';

    // base `route`
    public $baseRoute = 'roles';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'active',
    ];

    // protected $table = 'approles';

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'active' => 1,
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'name' => 'string',
        'active' => 'integer',
    ];

    // * ------------------------------------------------

    public static function foreignKeyName()
    {
        return Role::FOREIGN_KEY_NAME;
    }

    public function getRelated()
    {
        return [
            'users' => null,
            'permissions' => null,
            'assignees' => null,
            'assigners' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Permission, $this>
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'permission_role');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Role, $this>
     */
    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(self::class, null, 'assignee_role_id', 'assigner_role_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Role, $this>
     */
    public function assigners(): BelongsToMany
    {
        return $this->belongsToMany(self::class, null, 'assigner_role_id', 'assignee_role_id');
    }

    // * SCOPES -----------------------------------------

    public function scopeActive(Builder $query): void
    {
        $query->where('active', 1);
    }

    /**
     * note:
     * * reference: https://laravel.com/docs/6.x/eloquent#query-scopes.
     */
    public function scopeBasePermissions($query, $actions, $resources, $levels = null)
    {
        $filter = function ($query) use ($actions, $resources, $levels) {
            $ids = Permission::search($actions, $levels, $resources)->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        };

        return $query->where('active', 1)->where('name', 'base')->whereHas('permissions', $filter);
    }

    public function scopeUnassignable($query, $assignee, $assigners)
    {
        $filter = function ($query) use ($assignee) {
            $query->where('id', $assignee);
        };

        return $query->whereIn('id', $assigners)->whereHas('assignees', $filter)->doesntExist();
    }
}
