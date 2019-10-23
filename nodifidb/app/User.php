<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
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
        'name'=>'string',
        'email'=>'string',
        'email_verified_at'=>'datetime',
        'password'=>'string',
        'remember_token'=>'string',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];

    // default `type`
    public $type = 'users';
    // base `route`
    public $baseRoute = 'users';

    public function applications()
    {
        return $this->hasOne('\App\Models\Application', 'user_id', 'id');
    }

}
