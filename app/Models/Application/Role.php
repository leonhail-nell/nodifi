<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'approle_id';

    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    // default `type`
    public $type = 'approles';

    // base `route`
    public $baseRoute = 'approles';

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
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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
