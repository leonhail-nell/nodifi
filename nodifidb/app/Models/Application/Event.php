<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id'    => 'integer',
        'name'  => 'string',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'event_id';
    
    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'event_log'    => null,
        ];
    }

    public function eventlogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
