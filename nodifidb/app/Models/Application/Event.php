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

    protected $fillable = [
        'id' => 'integer',
        'name' => 'string',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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

    public function eventLogs(): HasMany
    {
        return $this->hasMany(EventLog::class);
    }

    public function listeners(): HasMany
    {
        return $this->hasMany(Listener::class);
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function webhooks(): BelongsToMany
    {
        return $this->belongsToMany(WebhookSubscription::class);
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
