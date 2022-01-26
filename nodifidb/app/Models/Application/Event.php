<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public $incrementing = false;

    protected $fillable = [
        'id'    => 'integer',
        'name'  => 'string',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'   => 'integer',
        'name' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
            'eventLogs' => 'event-logs',
            'listeners' => null,
        ];
    }

    public function eventLogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public function listeners() {
        return $this->hasMany('\App\Models\Flex\Listener');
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
