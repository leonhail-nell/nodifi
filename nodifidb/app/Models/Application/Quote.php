<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'results',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'             => 'integer',
        'quoteable_id'   => 'integer',
        'quoteable_type' => 'string',
        'results'        => 'object',
    ];

    public static $excludeFromSchemaAttributes = [
        'quoteable_type',
    ];

    // default `type`
    const TYPE = 'quotes';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'quote_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'source' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function source()
    {
        return $this->morphTo('quoteable');
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
