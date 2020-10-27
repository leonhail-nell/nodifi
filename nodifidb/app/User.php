<?php

namespace App;

use App\Events\User\Registered;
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
        'username'=>'string',
        'password'=>'string',
        'email'=>'string',
        'email_verified_at'=>'datetime',
        'remember_token'=>'string',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];

    // default `type`
    public $type = 'users';
    // base `route`
    public $baseRoute = 'users';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_id';

    public function getRelated()
    {
        return [
            'applications' => null,
            'groups' => null,
            'role' => null,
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

    public function applications()
    {
        return $this->hasMany('\App\Models\Application\Application', 'user_id', 'id');
    }

    public function role()
    {
        return $this->belongsTo('\App\Role');
    }

    public function groups()
    {
        return $this->belongsToMany('\App\Models\Application\Group', 'group_user');
    }

    public static function foreignKeyName()
    {
        return User::FOREIGN_KEY_NAME;
    }

    protected $dispatchesEvents  = [
        'created' => Registered::class, //laravel hooks https://laravel.com/docs/5.5/eloquent#events
    ];

    public static function loggedInEvent()
    {
        return 'users.loggedIn';
    }

    public static function registeredEvent()
    {
        return 'users.registered';
    }


}
