<?php

namespace App\Models\Application;

use App\Events\EventLog\Created;
use Illuminate\Database\Eloquent\Model;
use Laravel\Passport\Passport;

class EventLog extends Model
{

    protected $fillable = [
        'client_id',
        'user_id',
        'group_id',
        'application_id',
        'flow_id',
        'event_id',
        'ip'
    ];

    protected $casts = [
        'id'             => 'integer',
        'client_id'      => 'integer',
        'user_id'        => 'integer',
        'group_id'       => 'integer',
        'application_id' => 'integer',
        'flow_id'        => 'integer',
        'event_id'       => 'integer',
        'ip'             => 'string',

    ];

    public function getRelated()
    {
        return [
            'client'          => null,
            'users'           => null,
            'groups'          => null,
            'applications'    => null,
            'flowStatuses'    => null,
            'event'           => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return users attached
     */

    public function client()
    {
        return $this->belongsTo(Passport::clientModel());
    }

    public function users()
    {
        return $this->belongsTo('\App\User', 'user_id');
    }

    public function groups()
    {
        return $this->belongsTo('\App\Models\Application\Group', 'group_id');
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
