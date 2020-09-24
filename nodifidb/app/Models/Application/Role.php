<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
    ];

    protected $table = 'approles';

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
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];

    // default `type`
    public $type = 'approles';
    // base `route`
    public $baseRoute = 'approles';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'approle_id';

    public static function getRelated()
    {
        return [
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return Role::FOREIGN_KEY_NAME;
    }
}
