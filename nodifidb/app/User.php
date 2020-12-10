<?php

namespace App;

use App\Events\User\Registered;
use Doctrine\DBAL\Query\QueryBuilder;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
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
    public $type = 'users';
    // base `route`
    public $baseRoute = 'users';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_id';

    protected $dispatchesEvents  = [
        'created' => Registered::class, //laravel hooks https://laravel.com/docs/5.5/eloquent#events
    ];

    public function getRelated()
    {
        return [
            'createdApplications' => 'created-applications',
            'applications' => null,
            'groups' => null,
            'roles' => null,
            'organisation' => null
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

    public function groups()
    {
        return $this->belongsToMany('\App\Models\Application\Group', 'group_user');
    }

    public function organisation()
    {
        return $this->belongsTo('\App\Models\Application\Organisation');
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

    public static function registeredEvent()
    {
        return 'users.registered';
    }

    public static function filterToRole($query)
    {
        $authUser = config('auth.user');

        if (is_null($authUser)) return null;

        // admin, tenant-app-manager (no filter)
        if ($authUser->hasRoles([ '1-1', '2-2' ])) {
            return $query;
        }
        // tenant-app-viewer (limit only to users within his group)
        // todo: move this to group-{roles}
        else if ($authUser->hasRoles([ '2-1' ]))
        {
            $authUserGroups = $authUser->groups()->pluck('id')->toArray();

            $query = $query->join('group_user as gu', 'users.id', '=', 'gu.user_id')
                  ->whereIn('gu.group_id', $authUserGroups);
        }
        // default, see only self
        else {
            $query = $query->where('id', $authUser->id);
        }

        return $query;
    }
}
