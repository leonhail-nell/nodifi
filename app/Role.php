<?php

namespace App;

use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table(keyType: 'string', incrementing: false, timestamps: false)]
class Role extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'role_id';

    // default `type`
    public $type = 'roles';

    // base `route`
    public $baseRoute = 'roles';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'active',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'active' => 1,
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
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * @return BelongsToMany<Permission, $this>
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'permission_role');
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(self::class, null, 'assignee_role_id', 'assigner_role_id');
    }

    /**
     * @return BelongsToMany<Role, $this>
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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'name' => 'string',
            'active' => 'integer',
        ];
    }
}
