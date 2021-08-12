<?php

namespace App;

use App\Events\User\Registered;
use App\Events\User\Saved;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'active','username', 'email', 'password',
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
        'id'                 => 'integer',
        'organisation_id'    => 'integer',
        'created_by_user_id' => 'integer',
        'active'             => 'integer',
        'username'           => 'string',
        'password'           => 'string',
        'email'              => 'string',
        'email_verified_at'  => 'datetime',
        'remember_token'     => 'string',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];

    static $excludeFromSchemaAttributes = [
        'password'
    ];

    // default `type`
    const TYPE = 'users';
    // base `route`
    public $baseRoute = 'users';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_id';

    //laravel model hooks https://laravel.com/docs/6.x/eloquent#events
    protected $dispatchesEvents = [
        'saved'   => Saved::class,
    ];

    public function getRelated()
    {
        return [
            'createdApplications' => 'created-applications',
            'applications'        => null,
            'groups'              => null,
            'roles'               => null,
            'organisation'        => null,
            'userSetting'         => 'user-setting',
            'quoteSettings'       => 'quote-settings',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    // - source: https://laravel.com/docs/6.x/passport#customizing-the-username-field
    public function findForPassport($value)
    {
        $usernameOrEmail = function($query) use ($value) {
            return $query->where('username', $value)->orWhere('email', $value);
        };

        return $this->where($usernameOrEmail)->where('active', 1)->first();
    }

    public function creator()
    {
        return $this->belongsTo(self::class, 'created_by_user_id');
    }

    public function createdApplications()
    {
        return $this->hasMany('\App\Models\Application\Application', 'created_by_user_id', 'id');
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

    public function organisation()
    {
        return $this->belongsTo('\App\Models\Application\Organisation');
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

    public static function foreignKeyName()
    {
        return User::FOREIGN_KEY_NAME;
    }

    public static function loggedInEvent()
    {
        return 'users.loggedIn';
    }

    public function registeredEvent()
    {
        return 'users.registered';
    }

    public function forgotPasswordEvent()
    {
        return 'users.forgotPassword';
    }

    public function hasRole($names) {
        $names = is_array($names) ? $names : array($names);

        return $this->roles()->where('active', 1)->whereIn('name', $names)->exists();
    }

    public function hasRoles(Array $roles) {
        return $this->roles()->where('active', 1)->whereIn('id', $roles)->exists();
    }

    public function hasPermission($actions, $resources, $levels = null)
    {
        $filter = function ($query) use ($actions, $resources, $levels)
        {
            $ids = Permission::search($actions, $levels, $resources)->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        };

        $hasPermission = $this->roles()->where('active', 1)->whereHas('permissions', $filter)->exists();
        $hasBasePermission = Resources::hasBasePermissions($actions, $resources, $levels);

        return $hasPermission || $hasBasePermission;
    }

    public function canRead($level, $resource) {
        return $this->hasPermission('read', $resource, $level);
    }

    public static function filterToLevel($authUser, $query, $hasBasePermission)
    {
        if (is_null($authUser)) return $query->where('id', -1);

        $resourceIds = [-1]; // default, no records

        if ($authUser->canRead('organisation', self::TYPE)) {

            $org = $authUser->organisation;

            $orgUsers = $org->users->pluck('id')->toArray();

            $orgApps = $org->applications()->whereHas('users')->get()->all();
            $appUsers = array_map(function($app) {
                return $app->users->pluck('id')->toArray();
            }, $orgApps);
            $appUsers = collect($appUsers)->flatten()->unique()->all();

            $resourceIds = array_merge($orgUsers, $appUsers);
        }

        else if ($authUser->canRead('own', self::TYPE)) {
            $resourceIds = [$authUser->id];
        }

        return $query->whereIn('id', $resourceIds);
    }

    public function scopeOfGroups($query, $groups, $idsOnly = false) {

        $result = $query->whereHas('groups', function($query) use ($groups) {
            $query->whereIn('id', $groups);
        });

        return $idsOnly ? $result->pluck('id')->toArray() : $result;
    }
}
