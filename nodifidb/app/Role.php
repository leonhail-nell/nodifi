<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
    ];

    //protected $table = 'approles';

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'   => 'integer',
        'name' => 'string',
    ];

    // default `type`
    public $type = 'roles';
    // base `route`
    public $baseRoute = 'roles';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'role_id';

    public static function getRelated()
    {
        return [
        ];
    }
    
    public static function foreignKeyName()
    {
        return Role::FOREIGN_KEY_NAME;
    }

}
