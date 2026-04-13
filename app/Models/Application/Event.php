<?php

namespace App\Models\Application;

use App\Models\Flex\Listener;
use App\Models\Model;
use App\Models\Webhooks\WebhookSubscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'event_id';

    public $incrementing = false;

    /** @var list<string> */
    protected $fillable = [
        'id',
        'name',
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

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

    /**
     * @return HasMany<EventLog, $this>
     */
    public function eventLogs(): HasMany
    {
        return $this->hasMany(EventLog::class);
    }

    /**
     * @return HasMany<Listener, $this>
     */
    public function listeners(): HasMany
    {
        return $this->hasMany(Listener::class);
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return BelongsToMany<WebhookSubscription, $this>
     */
    public function webhooks(): BelongsToMany
    {
        return $this->belongsToMany(WebhookSubscription::class);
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
            'name' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
