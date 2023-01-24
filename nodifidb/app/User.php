<?php

namespace App;

use App\Events\User\Saved;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Connector;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    // default `type`
    const TYPE = 'users';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_id';

    public static $excludeFromSchemaAttributes = [
        'password',
        'remember_token',
    ];

    // base `route`
    public $baseRoute = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'active', 'username', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'created_by_user_id' => 'integer',
        'active' => 'integer',
        'username' => 'string',
        'password' => 'string',
        'email' => 'string',
        'email_verified_at' => 'datetime',
        'remember_token' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    //laravel model hooks https://laravel.com/docs/6.x/eloquent#events
    protected $dispatchesEvents = [
        'saved' => Saved::class,
    ];

    public function nextId(): int
    {
        return static::max('id') + 1;
    }

    public function getRelated()
    {
        return [
            'ownedApplications' => 'owned-applications',
            'applications' => null,
            'groups' => null,
            'roles' => null,
            'userSetting' => 'user-setting',
            'quoteSettings' => 'quote-settings',
            'committedCommitments' => 'committed-commitments',
            'committerCommitments' => 'committer-commitments',
            //'preference'          => null,
            'eventLogs' => 'event-logs',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    // - source: https://laravel.com/docs/6.x/passport#customizing-the-username-field
    public function findForPassport($value)
    {
        $usernameOrEmail = function ($query) use ($value) {
            return $query->where('username', $value)->orWhere('email', $value);
        };

        return $this->where($usernameOrEmail)->where('active', 1)->first();
    }

    public function creator()
    {
        return $this->belongsTo(self::class, 'created_by_user_id');
    }

    public function ownedApplications()
    {
        return $this->hasMany('\App\Models\Application\Application', 'owner_user_id', 'id');
    }

    public function ownedConnectors()
    {
        return $this->hasMany(Connector::class, 'owner_user_id', 'id');
    }

    public function applications()
    {
        return $this->belongsToMany('\App\Models\Application\Application', 'application_user');
    }

    public function roles()
    {
        return $this->belongsToMany('\App\Role');
    }

    public function groups()
    {
        return $this->belongsToMany('\App\Models\Application\Group', 'group_user');
    }

    public function userSetting()
    {
        return $this->morphOne('\App\Models\Application\UserSetting', 'settingable');
    }

    public function quoteSettings()
    {
        return $this->hasMany('\App\Models\Application\QuoteSetting');
    }

    public function eventLogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public function committedCommitments()
    {
        return $this->morphToMany('\App\Models\Application\Commitment', 'commitmentable');
    }

    public function committerCommitments()
    {
        return $this->hasMany('\App\Models\Application\Commitment', 'committer_user_id', 'id');
    }

    /*
        public function preference()
        {
            return $this->hasOne('\App\UserPreference');
        }
    */

    public static function foreignKeyName()
    {
        return User::FOREIGN_KEY_NAME;
    }

    public static function loggedInEvent()
    {
        return 'users.loggedIn';
    }

    public static function registeredEvent()
    {
        return 'users.registered';
    }

    public function forgotPasswordEvent()
    {
        return 'users.forgotPassword';
    }

    public function hasRole($names)
    {
        $names = is_array($names) ? $names : [$names];

        return $this->roles()->where('active', 1)->whereIn('name', $names)->exists();
    }

    public function hasRoles(array $roles)
    {
        return $this->roles()->where('active', 1)->whereIn('id', $roles)->exists();
    }

    public function hasPermission($actions, $resources, $levels = null)
    {
        $filter = function ($query) use ($actions, $resources, $levels) {
            $ids = Permission::search($actions, $levels, $resources)->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        };

        $permissionKey = implode('.', is_array($actions) ? $actions : [$actions]).'-'.
                         implode('.', is_array($resources) ? $resources : [$resources]).'-'.
                         implode('.', is_array($levels) ? $levels : [$levels]);

        $hasPermission = cache()->store('array')->remember("auth-permissions-{$this->id}-$permissionKey", 60 * 60 * 24, function () use ($filter) {
            return $this->roles()->where('active', 1)->whereHas('permissions', $filter)->exists();
        });

        $hasBasePermission = cache()->store('array')->remember("base-permissions-$permissionKey", 60 * 60 * 24, function () use ($actions, $resources, $levels) {
            return Resources::getClass('roles')::basePermissions($actions, $resources, $levels)->exists();
        });

        return $hasPermission || $hasBasePermission;
    }

    public function checkPermission(string $action, string $resource, string $level): bool
    {
        return $this
            ->roles
            ->where('active', 1)
            ->filter(fn ($role) => $role
                ->permissions
                ->filter(fn ($permission) => $permission->action === $action
                    && $permission->resource === $resource
                    && $permission->level === $level
                )
                ->isNotEmpty()
            )
            ->isNotEmpty();
    }

    public function canRead($level, $resource)
    {
        return $this->hasPermission('read', $resource, $level);
    }

    /**
     * ! ATTENTION:
     * * This is used by the following resources allAccessible method. Please be aware when updating this function.
     * * 1. QuoteSetting
     * * 2. UserSetting.
     *
     * * Please search for any other uses of this function.
     */
    public static function allAccessible($user): Collection
    {
        if (is_null($user)) {
            return collect([]);
        }

        if ($user->canRead('all', self::TYPE)) {
            return collect(self::all());
        }

        $records = collect([]);

        $groups = $user->groups->pluck('id')->toArray();

        if ($groups && $user->canRead('group', self::TYPE)) {
            $query = self::whereHas('groups', function ($query) use ($groups) {
                $query->whereIn('id', $groups);
            });

            $records = $records->merge($query->get());
        }

        if ($user->canRead('own', self::TYPE)) {
            $records = $records->merge([$user]);
        }

        return $records;
    }

    public function scopeOfGroups($query, $groups)
    {
        return $query->whereHas('groups', function ($query) use ($groups) {
            $query->whereIn('id', $groups);
        });
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', 1);
    }

    public function scopeInactive(Builder $query): void
    {
        $query->where('active', 0);
    }

    public function isB2b(): bool
    {
        return ($this->userSetting->b2b ?? 0) === 1;
    }

    public function isB2c(): bool
    {
        return ($this->userSetting->b2b ?? 0) === 0;
    }
}
