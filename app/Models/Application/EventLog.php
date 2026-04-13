<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Events\EventLog\Created;
use App\Models\Flex\Flow;
use App\Models\Model;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Passport\Passport;

class EventLog extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'event_log_id';

    /** @var list<string> */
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

    protected $dispatchesEvents = [
        'created' => Created::class,
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public static function log(string $eventName, array $metadata): void
    {
        if (! ($event = Event::firstWhere('name', $eventName))) {
            return;
        }

        static::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'ip' => request()->getClientIp(),
            'meta' => $metadata,
        ]);
    }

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
    public function client(): BelongsTo
    {
        return $this->belongsTo(Passport::clientModel());
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    /**
     * @return BelongsTo<Flow, $this>
     */
    public function flow(): BelongsTo
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'client_id' => 'string',
            'user_id' => 'string',
            'group_id' => 'string',
            'application_id' => 'string',
            'flow_id' => 'string',
            'event_id' => 'string',
            'ip' => 'string',
            'meta' => 'json',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
