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
        'username', 'email', 'password',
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
        'id'=>'integer',
        'organisation_id'=>'integer',
        'active'=>'integer',
        'username'=>'string',
        'password'=>'string',
        'email'=>'string',
        'email_verified_at'=>'datetime',
        'remember_token'=>'string',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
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
    protected $dispatchesEvents  = [
        'created' => Registered::class,
        'saved' => Saved::class,
    ];

    public function getRelated()
    {
        return [
            'createdApplications' => 'created-applications',
            'applications' => null,
            'groups' => null,
            'roles' => null,
            'organisation' => null,
            'userSetting' => 'user-setting'
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function findForPassport($username)
    {
        return $this->where('username', $username)->first();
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

    public function hasRoles(Array $roles) {
        return $this->roles()->whereIn('id', $roles)->exists();
    }

    public function hasPermission($actions, $resources, $levels = null)
    {
        $filter = function ($query) use ($actions, $resources, $levels)
        {
            $ids = Permission::search($actions, $levels, $resources)->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        };

        $hasPermission = $this->roles()->whereHas('permissions', $filter)->exists();
        $hasBasePermission = Resources::hasBasePermissions($actions, $resources, $levels);

        return $hasPermission || $hasBasePermission;
    }

    public function canRead($level, $resource) {
        return $this->hasPermission('read', $resource, $level);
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

    public function eventLogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public function hasRole($names)
    {
        $names = is_array($names) ? $names : array($names);

        return $this->roles()->whereIn('name', $names)->exists();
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

    public static function filterToLevel($authUser, $query, $hasBasePermission)
    {
        if (is_null($authUser))
        {
            if ($hasBasePermission('read')) {
                /**
                 * note:
                 * * if ever in the future we'll allow the base role to have access to the users resource
                 * * add that filter here
                 */
            }
            else if (config('auth.bypass')) {
                /**
                 * note:
                 * * allow read of user if bypassed
                 * * additional protection is added in SchemaHelper and the users/Schema itself
                 * * 1) No Attributes are returned
                 * * 2) No relationships are returned
                 * * 3) Only the IDs are exposed
                 */
            }
            else {
                /**
                 * note:
                 * * because this filterToLevel is also called upon resource creation (e.g. application has a relationship with users),
                 * * we need to allow it temporarily, we do this by querying an unknown record
                 */
                $query->where('id', -1);
            }

            return $query;
        }

        if ($authUser->canRead('organisation', self::TYPE)) {
            // todo $query;
        }

        else if ($authUser->canRead('group', self::TYPE)) {
            // todo $query;
        }

        else if ($authUser->canRead('own', self::TYPE)) {
            $query->where('id', $authUser->id);
        }

        return $query;
    }
}
