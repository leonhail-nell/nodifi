<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Box extends Model
{
    protected $fillable = [
        'folder',
        'iframe_url',
        'token',
        'b2c_folder',
        'b2c_iframe_url',
        'b2c_token',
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
        'id'                =>'integer',
        'application_id'    =>'string',
        'folder'            =>'integer',
        'iframe_url'        =>'string',
        'token'             =>'string',
        'b2c_folder'        =>'integer',
        'b2c_iframe_url'    =>'string',
        'b2c_token'         =>'string',
        'created_at'        =>'datetime',
        'updated_at'        =>'datetime',
    ];

    // default `type`
    public $type = 'boxes';
    // base `route`
    public $baseRoute = 'boxes';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'box_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public static function foreignKeyName()
    {
        return Box::FOREIGN_KEY_NAME;
    }
}
