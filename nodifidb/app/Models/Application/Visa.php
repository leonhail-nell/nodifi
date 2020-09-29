<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Visa extends Model
{
    protected $fillable = [
        'subclass',
        'name',
        'home_affairs_url',
    ];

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
        'id'               => 'integer',
        'subclass'         => 'string',
        'name'             => 'string',
        'home_affairs_url' => 'string',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    // default `type`
    public $type = 'visas';
    // base `route`
    public $baseRoute = 'visas';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'visa_id';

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

    public static function foreignKeyName()
    {
        return Visa::FOREIGN_KEY_NAME;
    }
}
