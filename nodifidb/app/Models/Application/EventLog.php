<?php

namespace App\Models\Application;

use App\Models\Flex\Flow;
use App\Models\Model;
use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Passport\Passport;

class EventLog extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'event_log_id';

    protected $fillable = [
        'client_id',
        'user_id',
        'group_id',
        'application_id',
        'flow_id',
        'event_id',
        'ip',
        'group_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'client_id' => 'integer',
        'user_id' => 'integer',
        'group_id' => 'integer',
        'application_id' => 'integer',
        'flow_id' => 'integer',
        'event_id' => 'integer',
        'ip' => 'string',
        'group_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRelated()
    {
        return [
            'client' => null,
            'user' => null,
            'application' => null,
            'event' => null,
            'flow' => null,
            'group' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return users attached.
     */
    public function client()
    {
        return $this->belongsTo(Passport::clientModel());
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    public function flow()
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
