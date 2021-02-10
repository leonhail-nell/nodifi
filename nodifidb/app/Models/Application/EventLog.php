<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class EventLog extends Model
{

    protected $fillable = [
        'user_id',
        'application_id',
        'flow_id',
        'event_id',
        'ip'
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'application_id' => 'integer',
        'flow_id' => 'integer',
        'event_id' => 'integer',
        'ip' => 'string',

    ];

    public function getRelated()
    {
        return [
            'users'    => null,
            'applications'    => null,
            'flowStatuses'    => null,
            'event'    => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return users attached
     */

    public function users()
    {
        return $this->belongsTo('\App\User', 'user_id');
    }

    public function applications()
    {
        return $this->belongsTo('\App\Models\Application\Application','application_id');
    }

    public function flowStatuses()
    {
        return $this->belongsTo('App\Models\Flex\FlowStatus');
    }

    public function flows()
    {
        return $this->belongsTo('App\Models\Flex\Flow', 'flow_id');
    }

    public function event()
    {
        return $this->belongsTo('\App\Models\Application\Event');
    }



}
