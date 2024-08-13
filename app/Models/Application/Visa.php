<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visa extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'visa_id';

    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    // default `type`
    public $type = 'visas';

    // base `route`
    public $baseRoute = 'visas';

    protected $fillable = [
        'subclass',
        'name',
        'home_affairs_url',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'subclass' => 'string',
        'name' => 'string',
        'home_affairs_url' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Visa::FOREIGN_KEY_NAME;
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }
}
