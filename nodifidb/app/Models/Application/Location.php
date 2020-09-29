<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name',
        'postcode',
        'locality',
        'state_abr',
        'country',
    ];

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
        'id'         => 'integer',
        'name'       => 'string',
        'postcode'   => 'string',
        'locality'   => 'string',
        'state_abr'  => 'string',
        'country'    => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // default `type`
    public $type = 'locations';
    // base `route`
    public $baseRoute = 'locations';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'location_id';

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
        return Location::FOREIGN_KEY_NAME;
    }
}
